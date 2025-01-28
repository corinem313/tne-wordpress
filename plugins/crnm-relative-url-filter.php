<?php
/**
 * Plugin Name: Relative URL Filter
 * Description: Converts all URLs in content to relative paths starting from "/wp-content/...".
 * Version: 1.0.0
 * Author: Corinem LLC
 * Author URI: https://corinem.com
 */

// Filter content before it is saved to the database
add_filter('content_save_pre', 'crnm_convert_urls_to_relative');

// Filter content before it is displayed
add_filter('the_content', 'crnm_convert_urls_to_relative');

/**
 * Hook into ACF to filter values when they are saved and loaded
 */
add_filter('acf/update_value', 'crnm_convert_urls_to_relative', 10, 3);
add_filter('acf/format_value', 'crnm_convert_urls_to_relative', 10, 3);

/**
 * Converts absolute URLs in the content to relative URLs starting from "/wp-content/...".
 *
 * @param mixed $value The value to filter (content or ACF field).
 * @param mixed $post_id (Optional) The post ID (for ACF compatibility).
 * @param mixed $field (Optional) The field array (for ACF compatibility).
 * @return mixed The filtered value with relative URLs.
 */
function crnm_convert_urls_to_relative($value, $post_id = null, $field = null) {
    // Check if the value is an array (e.g., for repeater or gallery fields in ACF)
    if (is_array($value)) {
        foreach ($value as $key => $sub_value) {
            $value[$key] = crnm_convert_urls_to_relative($sub_value);
        }
        return $value;
    }

    // Ensure the value is a string
    if (!is_string($value)) {
        return $value;
    }

    // Get the site URL to identify the base part of the absolute URL
    $site_url = home_url();

    // Define the pattern to match the site URL followed by "/wp-content/..."
    $pattern = '#'.preg_quote($site_url, '#').'/wp-content/(.*?)#';

    // Replace matches with relative URLs
    $value = preg_replace_callback($pattern, function($matches) {
        return '/wp-content/' . $matches[1];
    }, $value);

    return $value;
}
