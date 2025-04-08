<?php
/**
 * Admin Styles
 *
 * This file contains custom CSS for the admin area.
 */

// Add custom CSS for CPT icons in the admin menu
function crnm_admin_menu_icon_styles() {
    ?>
    <style>
        /* Orange color for CPT icons in the admin menu */
        #adminmenu .menu-icon-routine .dashicons,
        #adminmenu .menu-icon-workout .dashicons,
        #adminmenu .menu-icon-crnm_trainer .dashicons,
        #adminmenu .menu-icon-crnm_user_profile .dashicons {
            color: #ff6b00 !important; /* Orange color */
        }
        
        /* Hover effect for the menu items */
        #adminmenu .menu-icon-routine:hover .dashicons,
        #adminmenu .menu-icon-workout:hover .dashicons,
        #adminmenu .menu-icon-crnm_trainer:hover .dashicons,
        #adminmenu .menu-icon-crnm_user_profile:hover .dashicons {
            color: #ff8533 !important; /* Lighter orange on hover */
        }
        
        /* Alternative approach using post type icons */
        #adminmenu .menu-icon-routine .dashicons-admin-post,
        #adminmenu .menu-icon-workout .dashicons-admin-post,
        #adminmenu .menu-icon-crnm_trainer .dashicons-admin-post,
        #adminmenu .menu-icon-crnm_user_profile .dashicons-admin-post {
            color: #ff6b00 !important;
        }
        
        #adminmenu .menu-icon-routine:hover .dashicons-admin-post,
        #adminmenu .menu-icon-workout:hover .dashicons-admin-post,
        #adminmenu .menu-icon-crnm_trainer:hover .dashicons-admin-post,
        #adminmenu .menu-icon-crnm_user_profile:hover .dashicons-admin-post {
            color: #ff8533 !important;
        }
    </style>
    <?php
}
add_action('admin_head', 'crnm_admin_menu_icon_styles');

// Alternative approach using admin_enqueue_scripts
function crnm_admin_enqueue_styles() {
    wp_enqueue_style('crnm-admin-styles', CRNM_UP_URL . 'assets/admin-styles.css');
}
add_action('admin_enqueue_scripts', 'crnm_admin_enqueue_styles'); 