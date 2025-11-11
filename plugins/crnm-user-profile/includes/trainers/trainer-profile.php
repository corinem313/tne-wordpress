<?php

/**
 * Trainer Profile Post Type and Related Functionality
 * 
 * This file contains all the code related to the crnm_trainer post type,
 * including registration, ACF fields, and REST API filters.
 */

// Register Trainer Role
function crnm_add_trainer_role() {
    add_role(
        'trainer',
        'Trainer',
        array(
            'read' => true,
            'edit_posts' => false,
            'delete_posts' => false,
            'publish_posts' => false,
            'upload_files' => true,
            'edit_pages' => false,
            'edit_others_posts' => false,
            'edit_others_pages' => false,
            'edit_published_posts' => false,
            'publish_pages' => false,
            'delete_published_posts' => false,
            'delete_others_posts' => false,
            'delete_others_pages' => false,
            'delete_published_pages' => false,
            'delete_posts' => false,
            'delete_pages' => false,
            'read_private_posts' => false,
            'read_private_pages' => false,
            // Add specific capabilities for client profiles
            'edit_crnm_user_profile' => true,
            'edit_crnm_user_profiles' => true,
            'edit_others_crnm_user_profiles' => false,
            'publish_crnm_user_profiles' => true,
            'read_crnm_user_profile' => true,
            'delete_crnm_user_profile' => true,
            'delete_crnm_user_profiles' => true,
            'delete_others_crnm_user_profiles' => false,
            'delete_published_crnm_user_profiles' => true,
            // Add specific capabilities for workouts
            'read_workout' => true,
            'edit_workout' => true,
            'edit_workouts' => true,
            'edit_others_workouts' => false,
            'publish_workouts' => true,
            'delete_workout' => true,
            'delete_workouts' => true,
            'delete_others_workouts' => false,
            'delete_published_workouts' => true,
            // Add specific capabilities for routines
            'read_routine' => true,
            'edit_routine' => true,
            'edit_routines' => true,
            'edit_others_routines' => true,
            'publish_routines' => true,
            'delete_routine' => true,
            'delete_routines' => true,
            'delete_others_routines' => true,
            'delete_published_routines' => true,
        )
    );
}
add_action('init', 'crnm_add_trainer_role');

// Register the Trainer post type
function crnm_register_trainer_post_type() {
    register_post_type('crnm_trainer', [
        'labels' => [
            'name' => __('Trainers', 'crnm-user-profile'),
            'singular_name' => __('Trainer', 'crnm-user-profile'),
        ],
        'public' => false,
        'show_ui' => true,
        'supports' => ['title', 'custom-fields'],
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'rewrite' => false,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-businessman',
    ]);
}
add_action('init', 'crnm_register_trainer_post_type');

// Add custom CSS for the trainer post type icon
function crnm_trainer_icon_style() {
    ?>
    <style>
        #adminmenu .menu-icon-crnm_trainer .wp-menu-image::before {
            color: #ff6b00 !important;
        }
        #adminmenu .menu-icon-crnm_trainer:hover .wp-menu-image::before {
            color: #ff8533 !important;
        }
    </style>
    <?php
}
add_action('admin_head', 'crnm_trainer_icon_style');

// Add ACF fields for Trainer
add_action('acf/include_fields', function() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_trainer_fields',
        'title' => 'Trainer Profile Fields',
        'fields' => array(
            array(
                'key' => 'field_trainer_email',
                'label' => 'Email',
                'name' => 'email',
                'type' => 'email',
                'required' => 1,
                'show_in_rest' => 1,
            ),
            array(
                'key' => 'field_trainer_password',
                'label' => 'Password',
                'name' => 'password',
                'type' => 'password',
                'required' => 1,
                'show_in_rest' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'crnm_trainer',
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
    ));
});

// Create WordPress user when a new Trainer is created
function crnm_create_trainer_user($post_id) {
    // Only proceed if this is a new trainer post
    if (get_post_type($post_id) !== 'crnm_trainer' || get_post_status($post_id) !== 'publish') {
        return;
    }

    // Check if a user was already created for this trainer
    $existing_user_id = get_post_meta($post_id, '_trainer_user_id', true);
    if ($existing_user_id) {
        return;
    }

    // Get the trainer's email and password from ACF fields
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
        // Set the user role to trainer
        $user = new WP_User($user_id);
        $user->set_role('trainer');

        // Store the user ID in post meta for future reference
        update_post_meta($post_id, '_trainer_user_id', $user_id);
    }
}
add_action('acf/save_post', 'crnm_create_trainer_user', 20);

/**
 * Format trainer response for REST API
 * 
 * @param WP_REST_Response $response The response object
 * @param WP_Post $post The post object
 * @param WP_REST_Request $request The request object
 * @return WP_REST_Response The formatted response
 */
function crnm_format_trainer_response($response, $post, $request) {
    // Create a new response array with only the fields we want
    $formatted_response = [
        'id' => $post->ID,
        'title' => $post->post_title,
        'date' => date_i18n('F j, Y', strtotime($post->post_date)),
        'type' => $post->post_type,
        'acf' => []
    ];
    
    // Add ACF fields if they exist
    if (isset($response->data['acf'])) {
        $formatted_response['acf'] = [
            'email' => $response->data['acf']['email'] ?? null
        ];
    }
    
    // Replace the response data with our formatted data
    $response->data = $formatted_response;
    
    return $response;
}

// Filter REST API response for trainer post type
add_filter('rest_prepare_crnm_trainer', 'crnm_format_trainer_response', 10, 3);

// Handle REST API insert for trainer profile
add_action('rest_after_insert_crnm_trainer', function ($post, $request, $creating) {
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

        // Trigger the trainer profile save function with the email and password
        crnm_save_trainer_profile($post->ID, $email, $password);
    }
}, 10, 3);

/**
 * Save trainer profile and create/update associated WordPress user
 * 
 * @param int $post_id The trainer profile post ID
 * @param string|null $email The trainer's email
 * @param string|null $password The trainer's password
 */
function crnm_save_trainer_profile($post_id, $email = null, $password = null) {
    // Ensure this only runs for the 'crnm_trainer' post type
    if (get_post_type($post_id) !== 'crnm_trainer') return;

    // Avoid running on autosave or ACF's revisions
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;

    // Get email and password either from parameters or ACF fields
    $email = $email ?? get_field('email', $post_id);
    $password = $password ?? get_field('password', $post_id);
    $fullName = get_the_title($post_id);
    $firstName = explode(' ', $fullName)[0];
    $lastName = explode(' ', $fullName)[1];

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
            'first_name' => sanitize_text_field($firstName),
            'last_name' => sanitize_text_field($lastName),
            'user_pass'  => sanitize_text_field($password),
            'role'       => 'trainer',
        ]);

        // Handle errors
        if (is_wp_error($user_id)) {
            error_log('Trainer user creation error: ' . $user_id->get_error_message());
            return;
        }

        // Store the newly created user ID in post meta
        update_post_meta($post_id, '_trainer_user_id', $user_id);
    } else {
        // Update existing user's password if provided
        if (!empty($password)) {
            wp_set_password($password, $user_id);
        }
    }
}

// Hide other post types from trainer role
function crnm_hide_post_types_from_trainer() {
    if (current_user_can('trainer')) {
        // Remove access to Posts
        remove_menu_page('edit.php');
        // Remove access to Pages
        remove_menu_page('edit.php?post_type=page');
        remove_menu_page('edit.php?post_type=crnm_trainer');
        // Remove access to Media
        remove_menu_page('upload.php');
        // Remove access to Comments
        remove_menu_page('edit-comments.php');
        // Remove access to Tools
        remove_menu_page('tools.php');
        // Remove access to Settings
        remove_menu_page('options-general.php');
    }
}
add_action('admin_menu', 'crnm_hide_post_types_from_trainer', 999);

// Filter query to only show trainer's own content
function crnm_filter_trainer_content($query) {
    if (!is_admin() || !$query->is_main_query() || !current_user_can('trainer')) {
        return;
    }
    
    // Only modify queries for our custom post types
    // Note: routines are excluded so trainers can see and edit all routines
    if (in_array($query->get('post_type'), array('crnm_user_profile', 'workout'))) {
        $query->set('author', get_current_user_id());
    }
}
add_action('pre_get_posts', 'crnm_filter_trainer_content');

// Redirect trainers from restricted pages to their profile
function crnm_redirect_trainer_restricted_pages() {
    if (!is_admin() || !current_user_can('trainer')) {
        return;
    }

    global $pagenow;
    
    // List of restricted post types
    $restricted_post_types = array('post', 'page', 'crnm_trainer');
    
    // Check if we're on a restricted post type
    $current_post_type = isset($_GET['post_type']) ? $_GET['post_type'] : '';
    
    // Check if we're on a restricted page
    if (in_array($current_post_type, $restricted_post_types) || 
        in_array($pagenow, array('upload.php', 'edit-comments.php', 'tools.php', 'options-general.php'))) {
        
        // Get the trainer's profile ID
        $current_user_id = get_current_user_id();
        $trainer_profile = get_posts(array(
            'post_type' => 'crnm_trainer',
            'author' => $current_user_id,
            'posts_per_page' => 1,
            'fields' => 'ids'
        ));
        
        if (!empty($trainer_profile)) {
            $profile_id = $trainer_profile[0];
            wp_redirect(admin_url('post.php?post=' . $profile_id . '&action=edit'));
            exit;
        } else {
            // If no profile found, redirect to dashboard
            wp_redirect(admin_url('index.php'));
            exit;
        }
    }
}
add_action('admin_init', 'crnm_redirect_trainer_restricted_pages'); 