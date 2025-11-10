<?php
if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path(__FILE__) . 'logger.php';
require_once plugin_dir_path(__FILE__) . 'email.php';

/**
 * Register REST API endpoint for creating new students.
 */
add_action('rest_api_init', function () {
    register_rest_route('student-onboarding/v1', '/students', array(
        'methods'             => 'POST',
        'callback'            => 'so_handle_student_creation',
        'permission_callback' => '__return_true',
    ));
});

/**
 * Handle the creation of a new student.
 */
function so_handle_student_creation(WP_REST_Request $request) {
    $data = $request->get_json_params();
    so_log_api_activity($data, 'Incoming student registration request');

    // Default validation rules
    $default_rules = array(
        'student_name' => 'required',
        'email'        => 'required|email',
        'course'       => 'required',
    );

    $rules = apply_filters('plugin_name_student_validation_rules', $default_rules);

    // Validate required fields
    foreach ($rules as $field => $rule) {
        if (strpos($rule, 'required') !== false && empty($data[$field])) {
            so_log_message("Validation failed: Missing field {$field}", 'error');
            return new WP_REST_Response(array(
                'success' => false,
                'error_code' => 'missing_field',
                'message' => "Missing required field: {$field}",
            ), 400);
        }
    }

    // Prepare user data
    $user_data = array(
        'user_login' => sanitize_user($data['email']),
        'user_email' => sanitize_email($data['email']),
        'user_pass'  => wp_generate_password(),
        'display_name' => sanitize_text_field($data['student_name']),
        'role' => 'subscriber',
    );

    $user_data = apply_filters('plugin_name_pre_user_data', $user_data);

    // Try to create the user
    $user_id = wp_insert_user($user_data);

    if (is_wp_error($user_id)) {
        so_log_message('User creation failed: ' . $user_id->get_error_message(), 'error');
        return new WP_REST_Response(array(
            'success' => false,
            'error_code' => 'user_creation_failed',
            'message' => $user_id->get_error_message(),
        ), 500);
    }

    do_action('plugin_name_post_create_student', $user_id, $data);

    // Send welcome email
    $email_status = so_send_welcome_email($user_id, $data);
    so_log_message("Email status for user {$user_id}: {$email_status}");

    $response = array(
        'success' => true,
        'user_id' => $user_id,
        'message' => 'Student successfully registered',
        'email_status' => $email_status,
    );

    so_log_api_activity($response, 'Student registration response');
    return new WP_REST_Response($response, 200);
}
