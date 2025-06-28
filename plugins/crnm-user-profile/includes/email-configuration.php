<?php

/**
 * Email Configuration for CRNM User Profile Plugin
 * Optimized for WP Mail SMTP plugin
 */

// Configure WordPress email settings
function crnm_configure_email_settings() {
    // Add proper headers for better delivery
    add_filter('wp_mail_content_type', 'crnm_email_content_type');
    add_action('wp_mail_failed', 'crnm_log_email_errors');
}

// Set content type to HTML for better formatting
function crnm_email_content_type($content_type) {
    return 'text/html; charset=UTF-8';
}

// Log email errors for debugging
function crnm_log_email_errors($wp_error) {
    $error_message = $wp_error->get_error_message();
    error_log('CRNM Email Error: ' . $error_message);
}

// Enhanced email sending function with better headers
function crnm_send_enhanced_email($to, $subject, $message, $headers = '') {
    // Add proper headers
    $default_headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'X-Mailer: WordPress/' . get_bloginfo('version'),
        'Reply-To: ' . get_option('admin_email'),
    );
    
    if (is_array($headers)) {
        $headers = array_merge($default_headers, $headers);
    } else {
        $headers = implode("\r\n", $default_headers);
    }
    
    // Send email using WordPress wp_mail (which will use WP Mail SMTP if configured)
    $sent = wp_mail($to, $subject, $message, $headers);
    
    // Log the attempt
    if ($sent) {
        error_log('CRNM Email sent successfully to: ' . $to);
    } else {
        error_log('CRNM Email failed to send to: ' . $to);
    }
    
    return $sent;
}

// Check if WP Mail SMTP is active
function crnm_is_wp_mail_smtp_active() {
    return is_plugin_active('wp-mail-smtp/wp-mail-smtp.php');
}

// Get email configuration status
function crnm_get_email_status() {
    $status = array(
        'wp_mail_smtp_active' => crnm_is_wp_mail_smtp_active(),
        'admin_email' => get_option('admin_email'),
        'site_name' => get_bloginfo('name'),
        'site_url' => get_site_url(),
    );
    
    if (crnm_is_wp_mail_smtp_active()) {
        // Get WP Mail SMTP settings if available
        $smtp_options = get_option('wp_mail_smtp');
        if ($smtp_options) {
            $status['smtp_mailer'] = $smtp_options['mail']['mailer'] ?? 'unknown';
            $status['smtp_from_email'] = $smtp_options['mail']['from_email'] ?? 'not set';
            $status['smtp_from_name'] = $smtp_options['mail']['from_name'] ?? 'not set';
        }
    }
    
    return $status;
}

// Initialize email configuration
add_action('init', 'crnm_configure_email_settings');

// Test email function (for debugging)
function crnm_test_email_delivery() {
    if (current_user_can('manage_options') && isset($_GET['test_email'])) {
        $email_status = crnm_get_email_status();
        
        $test_message = '
        <html>
        <body>
            <h2>Test Email from CRNM User Profile Plugin</h2>
            <p>This is a test email to verify email delivery is working properly with WP Mail SMTP.</p>
            <p><strong>Email Configuration:</strong></p>
            <ul>
                <li>WP Mail SMTP Active: ' . ($email_status['wp_mail_smtp_active'] ? 'Yes' : 'No') . '</li>
                <li>Admin Email: ' . esc_html($email_status['admin_email']) . '</li>
                <li>Site Name: ' . esc_html($email_status['site_name']) . '</li>
                <li>Site URL: ' . esc_html($email_status['site_url']) . '</li>
            </ul>';
        
        if ($email_status['wp_mail_smtp_active']) {
            $test_message .= '
            <p><strong>WP Mail SMTP Settings:</strong></p>
            <ul>
                <li>Mailer: ' . esc_html($email_status['smtp_mailer']) . '</li>
                <li>From Email: ' . esc_html($email_status['smtp_from_email']) . '</li>
                <li>From Name: ' . esc_html($email_status['smtp_from_name']) . '</li>
            </ul>';
        }
        
        $test_message .= '
            <p>Time sent: ' . current_time('Y-m-d H:i:s') . '</p>
        </body>
        </html>';
        
        $sent = crnm_send_enhanced_email(
            get_option('admin_email'),
            'Test Email - CRNM User Profile Plugin (WP Mail SMTP)',
            $test_message
        );
        
        if ($sent) {
            wp_die('Test email sent successfully! Check your inbox. Email configuration details are included in the email.');
        } else {
            wp_die('Test email failed to send. Check error logs for details.');
        }
    }
}
add_action('init', 'crnm_test_email_delivery');

// Add admin notice for WP Mail SMTP status
function crnm_admin_email_notice() {
    if (current_user_can('manage_options')) {
        $email_status = crnm_get_email_status();
        
        if ($email_status['wp_mail_smtp_active']) {
            echo '<div class="notice notice-success">
                <p><strong>CRNM User Profile Plugin:</strong> WP Mail SMTP is active and configured. Email delivery should work properly.</p>
            </div>';
        } else {
            echo '<div class="notice notice-info">
                <p><strong>CRNM User Profile Plugin:</strong> For better email delivery, consider installing the <a href="' . admin_url('plugin-install.php?s=wp+mail+smtp&tab=search&type=term') . '">WP Mail SMTP</a> plugin.</p>
            </div>';
        }
    }
}
add_action('admin_notices', 'crnm_admin_email_notice'); 