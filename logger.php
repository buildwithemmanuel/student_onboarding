<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Prevent direct access

/**
 * Simple logger for Student Onboarding plugin
 *
 * Writes messages to so_log.txt in the plugin directory.
 * Example usage:
 *   so_log_message('New student created successfully.');
 *
 * @param string $message Log message text.
 * @param string $level   Log level: info|warning|error.
 */
function so_log_message( $message, $level = 'info' ) {
    $upload_dir = plugin_dir_path( __FILE__ );
    $log_file   = $upload_dir . 'so_log.txt';

    $timestamp  = date('Y-m-d H:i:s');
    $entry      = sprintf("[%s] [%s] %s\n", $timestamp, strtoupper($level), $message);

    // Try writing to log file
    try {
        file_put_contents($log_file, $entry, FILE_APPEND | LOCK_EX);
    } catch (Exception $e) {
        error_log("Student Onboarding Logger Error: " . $e->getMessage());
    }
}

/**
 * Helper to log REST API responses or errors.
 *
 * @param WP_REST_Request|array $context
 * @param string $message
 */
function so_log_api_activity( $context, $message = 'API event' ) {
    if ( is_object( $context ) && method_exists( $context, 'get_json_params' ) ) {
        $context = $context->get_json_params();
    }

    $context_str = is_array( $context ) ? json_encode( $context ) : (string) $context;
    so_log_message( $message . ' | Context: ' . $context_str );
}
