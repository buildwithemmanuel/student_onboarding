<?php
/*
Plugin Name: Student Onboarding
Description: Handles student onboarding via REST API
Version: 1.0
Author: Your Name
*/

if (!defined('ABSPATH')) exit;

// Include core files
require_once plugin_dir_path(__FILE__) . 'includes/api-endpoint.php';
require_once plugin_dir_path(__FILE__) . 'includes/email.php';
