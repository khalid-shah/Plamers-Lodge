<?php

if (!defined('ABSPATH')) {
    exit;
}

function mews_connector_defaults(): array
{
    return [
        'environment' => 'demo',
        'client_token' => '',
        'access_token' => '',
        'client_name' => 'Palmers Lodge Connector 1.0.0',
        'language_code' => 'en-GB',
        'culture_code' => 'en-GB',
        'sync_interval' => 'hourly',
    ];
}

function mews_connector_get_settings(): array
{
    $stored = get_option('mews_connector_settings', []);
    if (!is_array($stored)) {
        $stored = [];
    }
    return array_merge(mews_connector_defaults(), $stored);
}

function mews_connector_encrypt(string $value): string
{
    if ($value === '') {
        return '';
    }
    $key = hash('sha256', wp_salt('auth') . wp_salt('secure_auth'), true);
    $iv = random_bytes(16);
    $cipher = openssl_encrypt($value, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    if ($cipher === false) {
        return '';
    }
    return base64_encode($iv . $cipher);
}

function mews_connector_decrypt(string $value): string
{
    if ($value === '') {
        return '';
    }
    $raw = base64_decode($value, true);
    if ($raw === false || strlen($raw) < 17) {
        return '';
    }
    $key = hash('sha256', wp_salt('auth') . wp_salt('secure_auth'), true);
    $iv = substr($raw, 0, 16);
    $cipher = substr($raw, 16);
    $plain = openssl_decrypt($cipher, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    return is_string($plain) ? $plain : '';
}

function mews_connector_platform_address(): string
{
    $settings = mews_connector_get_settings();
    return $settings['environment'] === 'production'
        ? 'https://api.mews.com'
        : 'https://api.mews-demo.com';
}

function mews_connector_sync_interval(): string
{
    $interval = mews_connector_get_settings()['sync_interval'] ?? 'hourly';
    return in_array($interval, ['hourly', 'twicedaily', 'daily'], true) ? $interval : 'hourly';
}

function mews_connector_log(string $message, array $context = []): void
{
    $safe = $context;
    unset($safe['ClientToken'], $safe['AccessToken'], $safe['client_token'], $safe['access_token']);
    error_log('[mews-connector] ' . $message . ($safe ? ' ' . wp_json_encode($safe) : ''));
}

function mews_connector_upsert_post(string $post_type, string $mews_id, array $postarr, array $meta = []): int
{
    $existing = get_posts([
        'post_type' => $post_type,
        'post_status' => 'any',
        'posts_per_page' => 1,
        'fields' => 'ids',
        'meta_key' => '_mews_id',
        'meta_value' => $mews_id,
    ]);

    $postarr['post_type'] = $post_type;
    $postarr['post_status'] = $postarr['post_status'] ?? 'publish';

    if ($existing) {
        $postarr['ID'] = (int) $existing[0];
        $post_id = wp_update_post($postarr, true);
    } else {
        $post_id = wp_insert_post($postarr, true);
    }

    if (is_wp_error($post_id)) {
        mews_connector_log('Failed to upsert post', ['type' => $post_type, 'error' => $post_id->get_error_message()]);
        return 0;
    }

    update_post_meta($post_id, '_mews_id', $mews_id);
    foreach ($meta as $key => $value) {
        update_post_meta($post_id, $key, $value);
    }

    return (int) $post_id;
}

function mews_connector_localized(mixed $value, string $fallback = ''): string
{
    if (is_string($value)) {
        return $value;
    }
    if (!is_array($value)) {
        return $fallback;
    }
    foreach (['en-GB', 'en-US', 'en'] as $code) {
        if (!empty($value[$code]) && is_string($value[$code])) {
            return $value[$code];
        }
    }
    $first = reset($value);
    return is_string($first) ? $first : $fallback;
}

function mews_connector_format_address(?array $address): string
{
    if (!$address) {
        return '';
    }
    $parts = array_filter([
        $address['Line1'] ?? '',
        $address['Line2'] ?? '',
        $address['City'] ?? '',
        $address['PostalCode'] ?? '',
        $address['CountryCode'] ?? '',
    ]);
    return implode(', ', $parts);
}
