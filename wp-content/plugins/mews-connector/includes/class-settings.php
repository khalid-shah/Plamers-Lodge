<?php

if (!defined('ABSPATH')) {
    exit;
}

class Mews_Connector_Settings
{
    public static function init(): void
    {
        add_action('admin_menu', [self::class, 'menu']);
        add_action('admin_init', [self::class, 'register']);
        add_action('admin_post_mews_connector_test', [self::class, 'handle_test']);
        add_action('admin_post_mews_connector_sync', [self::class, 'handle_sync']);
        add_action('update_option_mews_connector_settings', [self::class, 'reschedule'], 10, 0);
    }

    public static function menu(): void
    {
        add_menu_page(
            'Mews Connector',
            'Mews Connector',
            'manage_options',
            'mews-connector',
            [self::class, 'render'],
            'dashicons-building',
            58
        );
    }

    public static function register(): void
    {
        register_setting('mews_connector', 'mews_connector_settings', [
            'type' => 'array',
            'sanitize_callback' => [self::class, 'sanitize'],
            'default' => mews_connector_defaults(),
        ]);
    }

    public static function sanitize($input): array
    {
        $current = mews_connector_get_settings();
        $input = is_array($input) ? $input : [];

        $environment = ($input['environment'] ?? '') === 'production' ? 'production' : 'demo';
        $interval = $input['sync_interval'] ?? 'hourly';
        if (!in_array($interval, ['hourly', 'twicedaily', 'daily'], true)) {
            $interval = 'hourly';
        }

        $client_token = trim((string) ($input['client_token'] ?? ''));
        $access_token = trim((string) ($input['access_token'] ?? ''));

        return [
            'environment' => $environment,
            'client_token' => $client_token !== '' ? mews_connector_encrypt($client_token) : $current['client_token'],
            'access_token' => $access_token !== '' ? mews_connector_encrypt($access_token) : $current['access_token'],
            'client_name' => sanitize_text_field($input['client_name'] ?? 'Palmers Lodge Connector 1.0.0'),
            'language_code' => sanitize_text_field($input['language_code'] ?? 'en-GB'),
            'culture_code' => sanitize_text_field($input['culture_code'] ?? 'en-GB'),
            'sync_interval' => $interval,
        ];
    }

    public static function reschedule(): void
    {
        wp_clear_scheduled_hook('mews_connector_scheduled_sync');
        wp_schedule_event(time() + 60, mews_connector_sync_interval(), 'mews_connector_scheduled_sync');
    }

    public static function handle_test(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die('Forbidden', 403);
        }
        check_admin_referer('mews_connector_test');

        try {
            $client = new Mews_Connector_Client();
            $result = $client->test_connection();
            $enterprise = $result['Enterprise']['Name'] ?? 'Connected';
            set_transient('mews_connector_admin_notice', [
                'type' => 'success',
                'message' => 'Connected to Mews. Enterprise: ' . $enterprise,
            ], 60);
        } catch (Throwable $e) {
            set_transient('mews_connector_admin_notice', [
                'type' => 'error',
                'message' => $e->getMessage(),
            ], 60);
        }

        wp_safe_redirect(admin_url('admin.php?page=mews-connector'));
        exit;
    }

    public static function handle_sync(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die('Forbidden', 403);
        }
        check_admin_referer('mews_connector_sync');

        try {
            $summary = Mews_Connector_Sync::run();
            set_transient('mews_connector_admin_notice', [
                'type' => 'success',
                'message' => sprintf(
                    'Sync complete. Properties: %d, services: %d, rooms: %d, products: %d.',
                    $summary['properties'],
                    $summary['services'],
                    $summary['rooms'],
                    $summary['products']
                ),
            ], 60);
        } catch (Throwable $e) {
            set_transient('mews_connector_admin_notice', [
                'type' => 'error',
                'message' => $e->getMessage(),
            ], 60);
        }

        wp_safe_redirect(admin_url('admin.php?page=mews-connector'));
        exit;
    }

    public static function render(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $settings = mews_connector_get_settings();
        $notice = get_transient('mews_connector_admin_notice');
        if ($notice) {
            delete_transient('mews_connector_admin_notice');
        }
        $last_sync = get_option('mews_connector_last_sync');
        $has_client = mews_connector_decrypt((string) $settings['client_token']) !== '';
        $has_access = mews_connector_decrypt((string) $settings['access_token']) !== '';
        ?>
        <div class="wrap">
            <h1>Mews Connector</h1>
            <?php if (is_array($notice)) : ?>
                <div class="notice notice-<?php echo $notice['type'] === 'success' ? 'success' : 'error'; ?>">
                    <p><?php echo esc_html($notice['message']); ?></p>
                </div>
            <?php endif; ?>
            <p>Credentials are stored encrypted and used only for server-side Connector API requests. Tokens are never printed in this form.</p>
            <form method="post" action="options.php">
                <?php settings_fields('mews_connector'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="mews-environment">Environment</label></th>
                        <td>
                            <select id="mews-environment" name="mews_connector_settings[environment]">
                                <option value="demo" <?php selected($settings['environment'], 'demo'); ?>>Demo (api.mews-demo.com)</option>
                                <option value="production" <?php selected($settings['environment'], 'production'); ?>>Production (api.mews.com)</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mews-client-token">Client token</label></th>
                        <td>
                            <input id="mews-client-token" class="regular-text" type="password" name="mews_connector_settings[client_token]" value="" autocomplete="new-password" placeholder="<?php echo $has_client ? 'Saved — enter a new token to replace' : 'Paste ClientToken'; ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mews-access-token">Access token</label></th>
                        <td>
                            <input id="mews-access-token" class="regular-text" type="password" name="mews_connector_settings[access_token]" value="" autocomplete="new-password" placeholder="<?php echo $has_access ? 'Saved — enter a new token to replace' : 'Paste AccessToken'; ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mews-client-name">Client name</label></th>
                        <td><input id="mews-client-name" class="regular-text" type="text" name="mews_connector_settings[client_name]" value="<?php echo esc_attr($settings['client_name']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mews-language">Language code</label></th>
                        <td><input id="mews-language" class="regular-text" type="text" name="mews_connector_settings[language_code]" value="<?php echo esc_attr($settings['language_code']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mews-culture">Culture code</label></th>
                        <td><input id="mews-culture" class="regular-text" type="text" name="mews_connector_settings[culture_code]" value="<?php echo esc_attr($settings['culture_code']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mews-interval">Sync interval</label></th>
                        <td>
                            <select id="mews-interval" name="mews_connector_settings[sync_interval]">
                                <option value="hourly" <?php selected($settings['sync_interval'], 'hourly'); ?>>Hourly</option>
                                <option value="twicedaily" <?php selected($settings['sync_interval'], 'twicedaily'); ?>>Twice daily</option>
                                <option value="daily" <?php selected($settings['sync_interval'], 'daily'); ?>>Daily</option>
                            </select>
                        </td>
                    </tr>
                </table>
                <?php submit_button('Save settings'); ?>
            </form>
            <p>
                <a class="button" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=mews_connector_test'), 'mews_connector_test')); ?>">Test connection</a>
                <a class="button button-primary" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=mews_connector_sync'), 'mews_connector_sync')); ?>">Sync now</a>
            </p>
            <?php if ($last_sync) : ?>
                <p>Last sync: <?php echo esc_html($last_sync); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }
}
