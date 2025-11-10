<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Validate student registration data
 */
function so_validate_student_data( $data ) {

    // Default validation rules
    $default_rules = array(
        'student_name' => array( 'required' => true, 'min_length' => 2 ),
        'email'        => array( 'required' => true, 'email' => true ),
        'course'       => array( 'required' => true )
    );

    // 🔹 Allow modification of validation rules
    $validation_rules = apply_filters( 'plugin_name_student_validation_rules', $default_rules );

    $errors = array();

    // Apply validation rules
    foreach ( $validation_rules as $field => $rules ) {
        $value = isset( $data[ $field ] ) ? trim( $data[ $field ] ) : '';

        if ( isset( $rules['required'] ) && $rules['required'] && empty( $value ) ) {
            $errors[] = ucfirst( $field ) . ' is required.';
        }

        if ( isset( $rules['min_length'] ) && strlen( $value ) < $rules['min_length'] ) {
            $errors[] = ucfirst( $field ) . ' must be at least ' . $rules['min_length'] . ' characters.';
        }

        if ( isset( $rules['email'] ) && $rules['email'] && ! filter_var( $value, FILTER_VALIDATE_EMAIL ) ) {
            $errors[] = 'Invalid email format.';
        }
    }

    return $errors;
}
