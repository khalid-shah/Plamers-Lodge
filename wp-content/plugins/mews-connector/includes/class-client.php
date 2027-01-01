<?php

if (!defined('ABSPATH')) {
    exit;
}

class Mews_Connector_Client
{
    private const MAX_ATTEMPTS = 5;
    private const PAGE_SIZE = 100;

    public function request(string $operation, array $payload = []): array
    {
        $settings = mews_connector_get_settings();
        $client_token = mews_connector_decrypt((string) $settings['client_token']);
        $access_token = mews_connector_decrypt((string) $settings['access_token']);

        if ($client_token === '' || $access_token === '') {
            throw new RuntimeException('Mews credentials are not configured.');
        }

        $url = mews_connector_platform_address() . '/api/connector/v1/' . ltrim($operation, '/');
        $body = array_merge($payload, [
            'ClientToken' => $client_token,
            'AccessToken' => $access_token,
            'Client' => $settings['client_name'] ?: 'Palmers Lodge Connector 1.0.0',
        ]);

        if (!empty($settings['language_code']) && !empty($settings['culture_code'])) {
            $body['LanguageCode'] = $settings['language_code'];
            $body['CultureCode'] = $settings['culture_code'];
        }

        $attempt = 0;
        $delay = 1;

        while ($attempt < self::MAX_ATTEMPTS) {
            $attempt++;
            $this->throttle();

            $response = wp_remote_post($url, [
                'timeout' => 45,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'body' => wp_json_encode($body),
            ]);

            if (is_wp_error($response)) {
                mews_connector_log('HTTP error', ['operation' => $operation, 'error' => $response->get_error_message()]);
                if ($attempt >= self::MAX_ATTEMPTS) {
                    throw new RuntimeException('Could not reach the Mews API.');
                }
                sleep($delay);
                $delay *= 2;
                continue;
            }

            $code = (int) wp_remote_retrieve_response_code($response);
            $raw = (string) wp_remote_retrieve_body($response);
            $decoded = json_decode($raw, true);
            $request_id = is_array($decoded) ? ($decoded['RequestId'] ?? '') : '';

            if ($code >= 200 && $code < 300 && is_array($decoded)) {
                return $decoded;
            }

            mews_connector_log('Mews API error', [
                'operation' => $operation,
                'status' => $code,
                'request_id' => $request_id,
                'message' => is_array($decoded) ? ($decoded['Message'] ?? '') : '',
            ]);

            if (in_array($code, [401, 403, 404], true)) {
                throw new RuntimeException($this->public_error($code, $decoded));
            }

            if ($code === 429 || $code === 408 || $code >= 500) {
                $retry_after = (int) wp_remote_retrieve_header($response, 'retry-after');
                $wait = $retry_after > 0 ? $retry_after : $delay;
                if ($attempt >= self::MAX_ATTEMPTS) {
                    throw new RuntimeException($this->public_error($code, $decoded));
                }
                sleep(min($wait, 30));
                $delay *= 2;
                continue;
            }

            throw new RuntimeException($this->public_error($code, $decoded));
        }

        throw new RuntimeException('Mews API request failed.');
    }

    public function paginate(string $operation, array $payload, string $collection_key): array
    {
        $items = [];
        $cursor = null;

        do {
            $page_payload = $payload;
            $page_payload['Limitation'] = [
                'Count' => self::PAGE_SIZE,
            ];
            if ($cursor) {
                $page_payload['Limitation']['Cursor'] = $cursor;
            }

            $response = $this->request($operation, $page_payload);
            $chunk = $response[$collection_key] ?? [];
            if (is_array($chunk)) {
                foreach ($chunk as $item) {
                    $items[] = $item;
                }
            }
            $cursor = $response['Cursor'] ?? null;
        } while (!empty($cursor));

        return $items;
    }

    public function test_connection(): array
    {
        return $this->request('configuration/get');
    }

    private function throttle(): void
    {
        $window = get_transient('mews_connector_rate_window');
        $now = time();
        if (!is_array($window) || ($now - (int) ($window['start'] ?? 0)) >= 30) {
            $window = ['start' => $now, 'count' => 0];
        }
        if ((int) $window['count'] >= 120) {
            $sleep = 30 - ($now - (int) $window['start']);
            if ($sleep > 0) {
                sleep($sleep);
            }
            $window = ['start' => time(), 'count' => 0];
        }
        $window['count'] = (int) $window['count'] + 1;
        set_transient('mews_connector_rate_window', $window, 60);
    }

    private function public_error(int $code, mixed $decoded): string
    {
        $message = is_array($decoded) ? (string) ($decoded['Message'] ?? '') : '';
        if ($code === 401) {
            return 'Mews authentication failed. Check the Client token and Access token.';
        }
        if ($code === 403) {
            return 'Mews refused the request. The tokens may lack permission for this operation.';
        }
        if ($code === 429) {
            return 'Mews rate limit reached. Try again shortly.';
        }
        return $message !== '' ? $message : 'Mews API request failed with status ' . $code . '.';
    }
}
