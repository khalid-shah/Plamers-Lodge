<?php

if (!defined('ABSPATH')) {
    exit;
}

if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('mews sync', static function (): void {
        $summary = Mews_Connector_Sync::run();
        WP_CLI::success(sprintf(
            'Synced properties=%d services=%d rooms=%d products=%d',
            $summary['properties'],
            $summary['services'],
            $summary['rooms'],
            $summary['products']
        ));
    });

    WP_CLI::add_command('mews test', static function (): void {
        $client = new Mews_Connector_Client();
        $result = $client->test_connection();
        WP_CLI::success('Connected: ' . ($result['Enterprise']['Name'] ?? 'ok'));
    });
}
