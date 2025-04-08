<?php

function crnm_process_user_login() {
    if (!isset($_POST['email']) || !isset($_POST['password'])) {
        wp_redirect(home_url('/login/?login=failed'));
        exit;
    }

    $email = sanitize_email($_POST['email']);
    $password = sanitize_text_field($_POST['password']);

    $user = get_user_by('email', $email);

    if (!$user) {
        wp_redirect(home_url('/login/?login=failed'));
        exit;
    }

    // Verify password
    if (!wp_check_password($password, $user->user_pass, $user->ID)) {
        wp_redirect(home_url('/login/?login=failed'));
        exit;
    }

    // Log in the user
    wp_set_current_user($user->ID);
    wp_set_auth_cookie($user->ID, true);

    // Redirect to the user's profile
    wp_redirect(home_url('/profile/' . $user->ID . '/'));
    exit;
}

// Ensure the function is triggered correctly
add_action('admin_post_nopriv_crnm_user_login', 'crnm_process_user_login');
add_action('admin_post_crnm_user_login', 'crnm_process_user_login'); // This ensures logged-in users can submit too


