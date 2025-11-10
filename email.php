<?php
if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path(__FILE__) . 'logger.php';

/**
 * Configure WordPress to send emails via MailHog
 */
add_action('phpmailer_init', function($phpmailer){
    $phpmailer->isSMTP();
    $phpmailer->Host       = 'mailhog';
    $phpmailer->Port       = 1025;
    $phpmailer->SMTPAuth   = false;
    $phpmailer->SMTPSecure = false;
});

/**
 * Send welcome email to a newly created user.
 */
function so_send_welcome_email( $user_id, $student_data ) {
    $user = get_userdata( $user_id );
    if ( ! $user ) {
        so_log_message("Email sending failed: invalid user ID {$user_id}", 'error');
        return 'failed';
    }

    $to = $user->user_email;
    $subject = sprintf( 'Welcome to %s, %s', get_bloginfo( 'name' ), $user->display_name ?: $student_data['student_name'] );
    $default_message = "Hi " . ( $user->display_name ?: $student_data['student_name'] ) . ",\n\n";
    $default_message .= "Welcome! Your student account has been created. You can log in using your email.\n\n";
    $default_message .= "Course: " . ( isset( $student_data['course'] ) ? esc_html( $student_data['course'] ) : '' ) . "\n\n";
    $default_message .= "Regards,\n" . get_bloginfo( 'name' );

    $content = array(
        'subject' => apply_filters( 'plugin_name_welcome_email_subject', $subject, $user_id ),
        'message' => apply_filters( 'plugin_name_welcome_email_content', $default_message, $user_id ),
        'headers' => apply_filters( 'plugin_name_welcome_email_headers', array( 'Content-Type: text/plain; charset=UTF-8' ), $user_id ),
    );

    $subject = wp_strip_all_tags( $content['subject'] );
    $message = wp_kses_post( $content['message'] );
    $headers = is_array( $content['headers'] ) ? $content['headers'] : array( $content['headers'] );

    so_log_message("Attempting to send email to {$to}");

    $sent = wp_mail( $to, $subject, $message, $headers );

    if ( $sent ) {
        so_log_message("Email successfully sent to {$to}", 'info');
        return 'sent';
    } else {
        so_log_message("Email failed to send to {$to}", 'error');
        return 'failed';
    }
}
