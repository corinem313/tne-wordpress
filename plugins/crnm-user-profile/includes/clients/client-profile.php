<?php

/**
 * Client Profile Post Type and Related Functionality
 * 
 * This file contains all the code related to the crnm_user_profile post type,
 * including registration, ACF fields, and REST API filters.
 */

// Register the Client Profile post type
function crnm_register_user_profile_post_type() {
    register_post_type('crnm_user_profile', [
        'labels' => [
            'name' => __('Clients', 'crnm-user-profile'),
            'singular_name' => __('Client', 'crnm-user-profile'),
        ],
        'public' => false,
        'show_ui' => true,
        'supports' => ['title', 'custom-fields'],
        'capability_type' => ['crnm_user_profile', 'crnm_user_profiles'],
        'map_meta_cap' => true,
        'rewrite' => false,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-groups',
    ]);
}
add_action('init', 'crnm_register_user_profile_post_type');

// Add custom CSS for the client profile post type icon
function crnm_client_profile_icon_style() {
    ?>
    <style>
        #adminmenu .menu-icon-crnm_user_profile .wp-menu-image::before {
            color: #ff6b00 !important;
        }
        #adminmenu .menu-icon-crnm_user_profile:hover .wp-menu-image::before {
            color: #ff8533 !important;
        }
    </style>
    <?php
}
add_action('admin_head', 'crnm_client_profile_icon_style');

// Add ACF fields for Client Profile
add_action('acf/include_fields', function() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_67dc8249ba94f',
        'title' => 'Client Profile Fields',
        'fields' => array(
            array(
                'key' => 'field_67dc824a1fdba',
                'label' => 'First Name',
                'name' => 'first_name',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'allow_in_bindings' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
                'show_in_rest' => 1,
            ),
            array(
                'key' => 'field_67dc824a1fdb9',
                'label' => 'Last Name',
                'name' => 'last_name',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'allow_in_bindings' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
                'show_in_rest' => 1,
            ),
            array(
                'key' => 'field_67dc824a1fdbb',
                'label' => 'Email',
                'name' => 'email',
                'aria-label' => '',
                'type' => 'email',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'allow_in_bindings' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'show_in_rest' => 1,
            ),
            array(
                'key' => 'field_67dc827a1fdbc',
                'label' => 'Password',
                'name' => 'password',
                'aria-label' => '',
                'type' => 'password',
                'instructions' => 'Note: Password will be set via email when the client profile is created.',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'allow_in_bindings' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'show_in_rest' => 0,
            ),
            array(
                'key' => 'field_trainer_selection',
                'label' => 'Trainer',
                'name' => 'trainer',
                'type' => 'post_object',
                'instructions' => 'Select the trainer assigned to this client',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'post_type' => array(
                    'crnm_trainer'
                ),
                'taxonomy' => '',
                'allow_null' => 1,
                'multiple' => 0,
                'return_format' => 'id',
                'ui' => 1,
                'show_in_rest' => 1,
            ),
            array(
                'key' => 'field_67dc824a1fdc1',
                'label' => 'Gender',
                'name' => 'gender',
                'aria-label' => '',
                'type' => 'select',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    'male' => 'Male',
                    'female' => 'Female',
                    'prefer_not_to_say' => 'Prefer not to say',
                ),
                'default_value' => '',
                'allow_null' => 1,
                'multiple' => 0,
                'ui' => 1,
                'return_format' => 'value',
                'ajax' => 0,
                'placeholder' => '',
                'allow_in_bindings' => 0,
                'show_in_rest' => 1,
            ),
            array(
                'key' => 'field_67dc824a1fdc2',
                'label' => 'Year of Birth',
                'name' => 'year_of_birth',
                'aria-label' => '',
                'type' => 'number',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'allow_in_bindings' => 0,
                'placeholder' => 'e.g., 1990',
                'prepend' => '',
                'append' => '',
                'min' => date('Y') - 90,
                'max' => date('Y') - 10,
                'step' => 1,
                'show_in_rest' => 1,
            ),
            array(
                'key' => 'field_67dc824a1fdc3',
                'label' => 'Weight (lbs)',
                'name' => 'weight',
                'aria-label' => '',
                'type' => 'number',
                'instructions' => 'Enter weight in pounds',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'allow_in_bindings' => 0,
                'placeholder' => 'e.g., 145',
                'prepend' => '',
                'append' => 'lbs',
                'min' => 50,
                'max' => 1000,
                'step' => 0.1,
                'show_in_rest' => 1,
            ),
            array(
                'key' => 'field_67dc824a1fdc4',
                'label' => 'Height (ft)',
                'name' => 'height',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => 'Enter height (e.g., 5\'6", 6\'0", 5\'11")',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '50',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'allow_in_bindings' => 0,
                'placeholder' => 'e.g., 5\'6"',
                'prepend' => '',
                'append' => 'ft',
                'maxlength' => '',
                'show_in_rest' => 1,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'crnm_user_profile',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'acf_after_title',
        'style' => 'default',
        'label_placement' => 'left',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 1,
        'acfe_display_title' => '',
        'acfe_autosync' => '',
        'acfe_form' => 0,
        'acfe_meta' => array(
            '67dc82db73e1d' => array(
                'acfe_meta_key' => '',
                'acfe_meta_value' => '',
            ),
            'acfcloneindex' => array(
                'acfe_meta_key' => '',
                'acfe_meta_value' => '',
            ),
        ),
        'acfe_note' => '',
    ));
});

// Filter to control which ACF fields are exposed in REST API
add_filter('rest_prepare_crnm_user_profile', function($response, $post, $request) {
    if (isset($response->data['acf'])) {
        $post_id = $post->ID;
        
        // Get ACF fields
        $acf_fields = get_fields($post_id);
        
        // Remove password field from ACF fields
        if (isset($acf_fields['password'])) {
            unset($acf_fields['password']);
        }

        // Get trainer information if assigned
        $trainer_info = null;
        if (isset($acf_fields['trainer']) && !empty($acf_fields['trainer'])) {
            $trainer_id = $acf_fields['trainer'];
            $trainer = get_post($trainer_id);
            if ($trainer) {
                $trainer_info = [
                    'id' => $trainer_id,
                    'name' => $trainer->post_title,
                    'email' => get_field('email', $trainer_id)
                ];
            }
        }
        
        // Create filtered ACF fields with only allowed fields
        $allowed_acf_fields = array(
            'first_name' => $acf_fields['first_name'] ?? null,
            'last_name' => $acf_fields['last_name'] ?? null,
            'email' => $acf_fields['email'] ?? null,
            'trainer' => $acf_fields['trainer'] ?? null,
            'gender' => $acf_fields['gender'] ?? null,
            'year_of_birth' => $acf_fields['year_of_birth'] ?? null,
            'weight' => $acf_fields['weight'] ?? null,
            'height' => $acf_fields['height'] ?? null,
            // Add your new field here, for example:
            // 'phone' => $acf_fields['phone'] ?? null,
            // 'address' => $acf_fields['address'] ?? null,
        );
        
        // Create client array similar to crnm_get_all_clients structure
        $client_data = [
            'id' => $post_id,
            'title' => get_the_title($post_id),
            'date' => get_the_date('', $post_id),
            'type' => get_post_type($post_id),
            'acf' => $allowed_acf_fields,
            'trainer' => $trainer_info
        ];
        
        // Replace the entire response data with our custom structure
        $response->set_data($client_data);
    }
    return $response;
}, 10, 3);

// Create WordPress user when a new Client Profile is created
function crnm_create_client_user($post_id) {
    // Only proceed if this is a new client profile post
    if (get_post_type($post_id) !== 'crnm_user_profile' || get_post_status($post_id) !== 'publish') {
        return;
    }

    // Check if a user was already created for this client
    $existing_user_id = get_post_meta($post_id, 'client_user_id', true);
    if ($existing_user_id) {
        return;
    }

    // Get the client's email and password from ACF fields
    $email = get_field('email', $post_id);
    $password = get_field('password', $post_id);
    $first_name = get_field('first_name', $post_id);
    $last_name = get_field('last_name', $post_id);

    if (!$email) {
        return;
    }

    // Create the user with a temporary password
    $temp_password = wp_generate_password(12, false);
    $user_id = wp_create_user(
        sanitize_user($email),
        $temp_password,
        $email
    );

    if (!is_wp_error($user_id)) {
        // Set the user role to frontend_user
        $user = new WP_User($user_id);
        $user->set_role('frontend_user');

        // Set the first name and last name if provided
        if ($first_name) {
            update_user_meta($user_id, 'first_name', $first_name);
        }
        if ($last_name) {
            update_user_meta($user_id, 'last_name', $last_name);
        }

        // Store the user ID in post meta for future reference
        update_post_meta($post_id, 'client_user_id', $user_id);

        // Send password reset email
        crnm_send_client_password_reset_email($user_id, $email, $first_name, $last_name);
    }
}
add_action('acf/save_post', 'crnm_create_client_user', 20);

// Handle password reset page
function crnm_handle_password_reset() {
    if (!is_page('reset-password')) {
        return;
    }

    $errors = new WP_Error();
    $success = false;

    // Check if we have the required parameters
    if (isset($_GET['key']) && isset($_GET['login'])) {
        $key = sanitize_text_field($_GET['key']);
        $login = sanitize_text_field($_GET['login']);
        
        // Verify the reset key
        $user = check_password_reset_key($key, $login);
        
        if (is_wp_error($user)) {
            if ($user->get_error_code() === 'expired_key') {
                $errors->add('expired_key', 'Your password reset link has expired. Please request a new one.');
            } else {
                $errors->add('invalid_key', 'Your password reset link appears to be invalid.');
            }
        } else {
            // Process password reset form submission
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pass1']) && isset($_POST['pass2'])) {
                $pass1 = sanitize_text_field($_POST['pass1']);
                $pass2 = sanitize_text_field($_POST['pass2']);
                
                // Validate passwords
                if (empty($pass1)) {
                    $errors->add('empty_password', 'Please enter a password.');
                } elseif ($pass1 !== $pass2) {
                    $errors->add('password_mismatch', 'The passwords do not match.');
                } elseif (strlen($pass1) < 6) {
                    $errors->add('password_too_short', 'Password must be at least 6 characters long.');
                } else {
                    // Reset the password
                    reset_password($user, $pass1);
                    $success = true;
                    
                    // Redirect to prevent form resubmission
                    wp_redirect(add_query_arg('success', '1', home_url('/reset-password/')));
                    exit;
                }
            }
        }
    } else {
        $errors->add('missing_params', 'Invalid password reset link.');
    }

    // Store errors in session for display
    if ($errors->has_errors()) {
        set_transient('crnm_password_reset_errors', $errors->get_error_messages(), 60);
    }
}
add_action('template_redirect', 'crnm_handle_password_reset');

// Handle REST API insert for client profile
add_action('rest_after_insert_crnm_user_profile', function ($post, $request, $creating) {
    if (!$creating) return;

    $fields = $request->get_param('fields');

    if (!empty($fields)) {
        if (isset($fields['date'])) {
            update_field('date', $fields['date'], $post->ID);
        }

        if (isset($fields['first_name'])) {
            update_field('first_name', $fields['first_name'], $post->ID);
        }

        if (isset($fields['last_name'])) {
            update_field('last_name', $fields['last_name'], $post->ID);
        }

        $email = $fields['email'] ?? null;
        $password = $fields['password'] ?? null;
        $first_name = $fields['first_name'] ?? null;
        $last_name = $fields['last_name'] ?? null;

        if (isset($fields['email'])) {
            update_field('email', $email, $post->ID);
        }

        if (isset($fields['password'])) {
            update_field('password', $password, $post->ID);
        }

        if (isset($fields['trainer'])) {
            update_field('trainer', $fields['trainer'], $post->ID);
        }

        if (isset($fields['gender'])) {
            update_field('gender', $fields['gender'], $post->ID);
        }

        if (isset($fields['year_of_birth'])) {
            update_field('year_of_birth', $fields['year_of_birth'], $post->ID);
        }

        if (isset($fields['weight'])) {
            update_field('weight', $fields['weight'], $post->ID);
        }

        if (isset($fields['height'])) {
            update_field('height', $fields['height'], $post->ID);
        }

        // Trigger the user profile save function with all the necessary data
        crnm_save_user_profile($post->ID, $email, $password, $first_name, $last_name);
    }
}, 10, 3);

// Add custom columns to the client profile list
function crnm_add_user_profile_columns($columns) {
    $new_columns = [];

    // Keep the checkbox
    if (isset($columns['cb'])) {
        $new_columns['cb'] = $columns['cb'];
    }

    // Add our custom columns
    $new_columns['title'] = __('Client Name');
    $new_columns['email'] = __('Email');
    $new_columns['trainer'] = __('Trainer');
    $new_columns['date'] = __('Date');

    return $new_columns;
}
add_filter('manage_crnm_user_profile_posts_columns', 'crnm_add_user_profile_columns');

// Render custom column content
function crnm_render_user_profile_columns($column, $post_id) {
    if ($column === 'email') {
        $email = get_field('email', $post_id);
        if ($email) {
            echo esc_html($email);
        } else {
            echo '—';
        }
    } elseif ($column === 'trainer') {
        $trainer_id = get_field('trainer', $post_id);
        if ($trainer_id) {
            echo esc_html(get_the_title($trainer_id));
        } else {
            echo '—';
        }
    }
}
add_action('manage_crnm_user_profile_posts_custom_column', 'crnm_render_user_profile_columns', 10, 2); 