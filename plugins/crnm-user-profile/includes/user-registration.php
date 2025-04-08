<?php

function crnm_create_frontend_user_role() {
    if (!get_role('frontend_user')) {
        add_role('frontend_user', __('Frontend User'), [
            'read'           => true,
            'edit_posts'     => false,
            'delete_posts'   => false,
            'upload_files'   => false,
        ]);
    }
}
add_action('init', 'crnm_create_frontend_user_role');


function crnm_save_user_profile($post_id, $email = null, $password = null) {
    // Ensure this only runs for the 'crnm_user_profile' post type
    if (get_post_type($post_id) !== 'crnm_user_profile') return;

    // Avoid running on autosave or ACF's revisions
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;

    // Get email and password either from parameters or ACF fields
    $email = $email ?? get_field('email', $post_id);
    $password = $password ?? get_field('password', $post_id);

    // Ensure required fields are filled
    if (empty($email) || empty($password)) return;

    // Get user ID dynamically based on email
    $user = get_user_by('email', $email);
    $user_id = $user ? $user->ID : null;

    if (!$user_id) {
        // Create new WordPress user
        $user_id = wp_insert_user([
            'user_login' => sanitize_email($email),
            'user_email' => sanitize_email($email),
            'user_pass'  => sanitize_text_field($password),
            'role'       => 'frontend_user',
        ]);

        // Handle errors
        if (is_wp_error($user_id)) {
            error_log('User creation error: ' . $user_id->get_error_message());
            return;
        }

        // Store the newly created user ID in ACF field
        update_field('user_id', $user_id, $post_id);
    } else {
        // Update existing user's password
        $updated = wp_update_user([
            'ID'        => $user_id,
            'user_pass' => sanitize_text_field($password),
        ]);

        if (is_wp_error($updated)) {
            error_log('User update error: ' . $updated->get_error_message());
        }
    }
}
add_action('acf/save_post', 'crnm_save_user_profile', 20);

