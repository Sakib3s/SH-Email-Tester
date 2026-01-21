<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

wp_clear_scheduled_hook('shet_clear_logs');

global $wpdb;
$shet_table_name = $wpdb->prefix . 'shet_email_tester_logs';

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
$wpdb->query(
    $wpdb->prepare(
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange
        'DROP TABLE IF EXISTS %i',
        $shet_table_name
    )
);

wp_cache_delete('shet_logs_table_exists', 'shet_email_tester');
