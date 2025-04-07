<?php

class CRNM_Utils {
    protected $loader;
    protected $plugin_name;
    protected $version;

    public function __construct() {
        $this->version = CRNM_UTILS_VERSION;
        $this->plugin_name = 'crnm-utils';
        
        $this->load_dependencies();
        $this->define_admin_hooks();
    }

    private function load_dependencies() {
        // Load any required files here
    }

    private function define_admin_hooks() {
        // Add admin scripts and styles
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        
        // Add the roles menu
        add_action('admin_menu', array($this, 'add_roles_menu'));
    }

    public function enqueue_admin_scripts($hook) {
        // Only load on roles page
        if ($hook != 'users_page_crnm-show-roles') {
            return;
        }

        wp_enqueue_style(
            $this->plugin_name,
            CRNM_UTILS_PLUGIN_URL . 'admin/css/crnm-utils-admin.css',
            array(),
            $this->version
        );
    }

    public function add_roles_menu() {
        add_users_page(
            'User Roles',             // Page title
            'User Roles',             // Menu title
            'manage_options',         // Capability (only admin)
            'crnm-show-roles',        // Menu slug
            array($this, 'show_roles_page')    // Callback function
        );
    }

    public function show_roles_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to access this page.'));
        }

        global $wp_roles;
        if (!isset($wp_roles)) {
            $wp_roles = new WP_Roles();
        }

        $roles = $wp_roles->roles;

        echo '<div class="wrap">';
        echo '<h1>User Roles</h1>';
        echo '<p>Below is a list of all user roles available on your WordPress site:</p>';
        
        if (!empty($roles)) {
            echo '<table class="widefat fixed" cellspacing="0">';
            echo '<thead><tr><th>Role Name</th><th>Role Key</th></tr></thead>';
            echo '<tbody>';
            
            foreach ($roles as $role_key => $role) {
                echo '<tr>';
                echo '<td><strong>' . esc_html($role['name']) . '</strong></td>';
                echo '<td>' . esc_html($role_key) . '</td>';
                echo '</tr>';
            }
            
            echo '</tbody></table>';
        } else {
            echo '<p>No roles found.</p>';
        }

        echo '</div>';
    }

    public function run() {
        // Plugin initialization code here
    }
} 