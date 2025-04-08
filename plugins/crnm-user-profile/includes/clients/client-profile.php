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
                'instructions' => '',
                'required' => 1,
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
        // Create a new array with only the fields we want to expose
        $allowed_fields = array(
            'email' => $response->data['acf']['email'] ?? null,
            // Add your new field here, for example:
            // 'phone' => $response->data['acf']['phone'] ?? null,
            // 'address' => $response->data['acf']['address'] ?? null,
        );
        $response->data['acf'] = $allowed_fields;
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
    $existing_user_id = get_post_meta($post_id, '_client_user_id', true);
    if ($existing_user_id) {
        return;
    }

    // Get the client's email and password from ACF fields
    $email = get_field('email', $post_id);
    $password = get_field('password', $post_id);

    if (!$email || !$password) {
        return;
    }

    // Create the user
    $user_id = wp_create_user(
        sanitize_user($email),
        $password,
        $email
    );

    if (!is_wp_error($user_id)) {
        // Set the user role to client
        $user = new WP_User($user_id);
        $user->set_role('client');

        // Store the user ID in post meta for future reference
        update_post_meta($post_id, '_client_user_id', $user_id);
    }
}
add_action('acf/save_post', 'crnm_create_client_user', 20);

// Handle REST API insert for client profile
add_action('rest_after_insert_crnm_user_profile', function ($post, $request, $creating) {
    if (!$creating) return;

    $fields = $request->get_param('fields');

    if (!empty($fields)) {
        if (isset($fields['date'])) {
            update_field('date', $fields['date'], $post->ID);
        }

        $email = $fields['email'] ?? null;
        $password = $fields['password'] ?? null;

        if (isset($fields['email'])) {
            update_field('email', $email, $post->ID);
        }

        if (isset($fields['password'])) {
            update_field('password', $password, $post->ID);
        }

        if (isset($fields['trainer'])) {
            update_field('trainer', $fields['trainer'], $post->ID);
        }

        // Trigger the user profile save function with the email and password
        crnm_save_user_profile($post->ID, $email, $password);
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