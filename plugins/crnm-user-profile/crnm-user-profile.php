<?php
/**
 * Plugin Name: Workout Profile Manager
 * Description: A comprehensive workout management system for trainers and clients. Features include trainer-client profiles, workout routines and secure API access for workout data management.
 * Version: 1.0.0
 * Author: Corinem LLC
 * Author URI: https://corinem.com
 * License: GPL2
 * Text Domain: crnm-user-profile
 */

if (!defined('ABSPATH')) exit;

define('CRNM_UP_PATH', plugin_dir_path(__FILE__));
define('CRNM_UP_URL', plugin_dir_url(__FILE__));

require_once CRNM_UP_PATH . 'includes/post-type.php';
require_once CRNM_UP_PATH . 'includes/profile-page.php';
require_once CRNM_UP_PATH . 'includes/user-registration.php';
require_once CRNM_UP_PATH . 'includes/email-configuration.php';
require_once CRNM_UP_PATH . 'includes/api-endpoints.php';
require_once CRNM_UP_PATH . 'includes/authentication.php';
require_once CRNM_UP_PATH . 'includes/helpers.php';
require_once CRNM_UP_PATH . 'includes/json-basic-auth.php';
require_once CRNM_UP_PATH . 'includes/jwt-auth.php';
require_once CRNM_UP_PATH . 'includes/admin-styles.php';

function crnm_enqueue_assets() {
    wp_enqueue_style('crnm-user-profile-css', CRNM_UP_URL . 'assets/styles.css');
    wp_enqueue_script('crnm-user-profile-js', CRNM_UP_URL . 'assets/scripts.js', ['jquery'], null, true);
}
add_action('wp_enqueue_scripts', 'crnm_enqueue_assets');


function crnm_create_login_page() {
  $page = get_page_by_path('login');
  if (!$page) {
      wp_insert_post([
          'post_title'    => 'Login',
          'post_name'     => 'login',
          'post_status'   => 'publish',
          'post_type'     => 'page',
          'post_content'  => '[crnm_login_form]', // Custom shortcode
      ]);
  }
}
register_activation_hook(__FILE__, 'crnm_create_login_page');

function crnm_create_reset_password_page() {
  $page = get_page_by_path('reset-password');
  if (!$page) {
      wp_insert_post([
          'post_title'    => 'Reset Password',
          'post_name'     => 'reset-password',
          'post_status'   => 'publish',
          'post_type'     => 'page',
          'post_content'  => '[crnm_reset_password_form]', // Custom shortcode
      ]);
  }
}
register_activation_hook(__FILE__, 'crnm_create_reset_password_page');

function crnm_login_form_shortcode() {
  ob_start();
  include CRNM_UP_PATH . 'templates/login-form.php';
  return ob_get_clean();
}
add_shortcode('crnm_login_form', 'crnm_login_form_shortcode');

function crnm_reset_password_form_shortcode() {
  ob_start();
  include CRNM_UP_PATH . 'templates/reset-password.php';
  return ob_get_clean();
}
add_shortcode('crnm_reset_password_form', 'crnm_reset_password_form_shortcode');


