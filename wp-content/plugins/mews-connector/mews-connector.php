<?php
/**
 * Plugin Name: Mews Connector
 * Description: Server-side Mews Connector API sync for Palmers Lodge properties, services, rooms, and Elementor fields.
 * Version: 1.0.0
 * Author: Palmers Lodge
 * Requires at least: 6.4
 * Requires PHP: 8.1
 */

if (!defined('ABSPATH')) {
    exit;
}

define('MEWS_CONNECTOR_VERSION', '1.0.0');
define('MEWS_CONNECTOR_FILE', __FILE__);
define('MEWS_CONNECTOR_DIR', plugin_dir_path(__FILE__));
define('MEWS_CONNECTOR_URL', plugin_dir_url(__FILE__));

require_once MEWS_CONNECTOR_DIR . 'includes/helpers.php';
require_once MEWS_CONNECTOR_DIR . 'includes/class-client.php';
require_once MEWS_CONNECTOR_DIR . 'includes/class-settings.php';
require_once MEWS_CONNECTOR_DIR . 'includes/class-cpts.php';
require_once MEWS_CONNECTOR_DIR . 'includes/class-sync.php';
require_once MEWS_CONNECTOR_DIR . 'includes/class-events.php';
require_once MEWS_CONNECTOR_DIR . 'includes/class-elementor.php';
require_once MEWS_CONNECTOR_DIR . 'includes/class-cli.php';

register_activation_hook(__FILE__, 'mews_connector_activate');
register_deactivation_hook(__FILE__, 'mews_connector_deactivate');

function mews_connector_activate(): void
{
    mews_connector_register_cpts();
    mews_connector_register_event_cpt();
    flush_rewrite_rules();
    if (!wp_next_scheduled('mews_connector_scheduled_sync')) {
        wp_schedule_event(time() + 60, mews_connector_sync_interval(), 'mews_connector_scheduled_sync');
    }
}

function mews_connector_deactivate(): void
{
    wp_clear_scheduled_hook('mews_connector_scheduled_sync');
    flush_rewrite_rules();
}

add_action('plugins_loaded', static function (): void {
    Mews_Connector_Settings::init();
    Mews_Connector_Sync::init();
    Mews_Connector_Events::init();
    Mews_Connector_Elementor::init();
});
