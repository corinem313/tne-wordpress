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


function crnm_save_user_profile($post_id, $email = null, $password = null, $first_name = null, $last_name = null) {
    // Ensure this only runs for the 'crnm_user_profile' post type
    if (get_post_type($post_id) !== 'crnm_user_profile') return;

    // Avoid running on autosave or ACF's revisions
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;

    // Get email and other fields either from parameters or ACF fields
    $email = $email ?? get_field('email', $post_id);
    $first_name = $first_name ?? get_field('first_name', $post_id);
    $last_name = $last_name ?? get_field('last_name', $post_id);

    // Ensure required fields are filled (email is required, password is not)
    if (empty($email)) return;

    // Check if a user was already created for this client
    $existing_user_id = get_post_meta($post_id, 'client_user_id', true);
    if ($existing_user_id) {
        // User already exists, just update the profile
        $user = get_user_by('ID', $existing_user_id);
        if ($user) {
            // Update user meta
            if ($first_name) {
                update_user_meta($existing_user_id, 'first_name', sanitize_text_field($first_name));
            }
            if ($last_name) {
                update_user_meta($existing_user_id, 'last_name', sanitize_text_field($last_name));
            }
        }
        return;
    }

    // Get user ID dynamically based on email
    $user = get_user_by('email', $email);
    $user_id = $user ? $user->ID : null;

    if (!$user_id) {
        // Create new WordPress user with temporary password
        $temp_password = wp_generate_password(12, false);
        $user_id = wp_insert_user([
            'user_login' => sanitize_email($email),
            'user_email' => sanitize_email($email),
            'user_pass'  => $temp_password,
            'role'       => 'frontend_user',
        ]);

        // Handle errors
        if (is_wp_error($user_id)) {
            error_log('User creation error: ' . $user_id->get_error_message());
            return;
        }

        // Store the newly created user ID in post meta
        update_post_meta($post_id, 'client_user_id', $user_id);

        // Set the first name and last name if provided
        if ($first_name) {
            update_user_meta($user_id, 'first_name', sanitize_text_field($first_name));
        }
        if ($last_name) {
            update_user_meta($user_id, 'last_name', sanitize_text_field($last_name));
        }

        // Send password reset email
        crnm_send_client_password_reset_email($user_id, $email, $first_name, $last_name);
    } else {
        // User exists but not linked to this post, link them
        update_post_meta($post_id, 'client_user_id', $user_id);
        
        // Update user meta
        if ($first_name) {
            update_user_meta($user_id, 'first_name', sanitize_text_field($first_name));
        }
        if ($last_name) {
            update_user_meta($user_id, 'last_name', sanitize_text_field($last_name));
        }
    }
}
add_action('acf/save_post', 'crnm_save_user_profile', 20);

// Send password reset email to newly created client
function crnm_send_client_password_reset_email($user_id, $email, $first_name, $last_name) {
    $user = get_user_by('ID', $user_id);
    if (!$user) {
        return false;
    }

    // Generate password reset key
    $key = get_password_reset_key($user);
    if (is_wp_error($key)) {
        return false;
    }

    // Get site information
    $site_name = get_bloginfo('name');
    $site_url = get_site_url();
    $admin_email = get_option('admin_email');

    // Create personalized message
    $display_name = trim($first_name . ' ' . $last_name);
    if (empty($display_name)) {
        $display_name = $email;
    }

    // Create HTML email template
    $reset_link = add_query_arg(array(
        'action' => 'rp',
        'key' => $key,
        'login' => rawurlencode($user->user_login)
    ), home_url('/reset-password/'));

    // Get the logo URL from the site
    $logo_url = '';
    $custom_logo_id = get_theme_mod('custom_logo');
    if ($custom_logo_id) {
        $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
    }
    
    // Fallback to default logo if no custom logo is set
    if (!$logo_url) {
        $logo_url = get_site_url() . '/wp-content/uploads/2025/01/TNE-Logo-Light.png';
    }
    
    $html_message = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Set Your Password</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #E63946; color: white; padding: 20px; text-align: center; }
            .content { padding: 30px; background: #f9f9f9; }
            .button { display: inline-block; boder: 1px solid #E63946; color: #E63946; padding: 12px 24px; text-decoration: none; border-radius: 4px; margin: 20px 0; background-color: white; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 14px; }
            .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 4px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <img src="' . esc_url($logo_url) . '" alt="' . esc_attr($site_name) . ' Logo" style="max-height: 60px; margin-bottom: 15px;">
                <h1>' . esc_html($site_name) . '</h1>
            </div>
            <div class="content">
                <h2>Hello ' . esc_html($display_name) . ',</h2>
                
                <p>Your client account has been created on <strong>' . esc_html($site_name) . '</strong>.</p>
                
                <p>To set your password and access your account, please click the button below:</p>
                
                <div style="text-align: center;">
                    <a href="' . esc_url($reset_link) . '" class="button">Set Your Password</a>
                </div>
                
                <div class="warning">
                    <strong>Important:</strong> This link will expire in 24 hours for security reasons.
                </div>
                
                <p>If the button above doesn\'t work, you can copy and paste this link into your browser:</p>
                <p style="word-break: break-all; color: #E63946;">' . esc_url($reset_link) . '</p>
                
                <p>If you did not request this account or have any questions, please contact us at <a href="mailto:' . esc_attr($admin_email) . '">' . esc_html($admin_email) . '</a>.</p>
            </div>
            <div class="footer">
                <p>Best regards,<br>The ' . esc_html($site_name) . ' Team</p>
                <p><small>This email was sent from ' . esc_html($site_url) . '</small></p>
            </div>
        </div>
    </body>
    </html>';

    $subject = sprintf('[%s] Set Your Password', $site_name);

    // Use enhanced email function
    $sent = crnm_send_enhanced_email($email, $subject, $html_message);

    return $sent;
}

