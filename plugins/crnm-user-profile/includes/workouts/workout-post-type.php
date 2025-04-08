<?php
/**
 * Workout Post Type
 * 
 * This file contains all functionality related to the workout post type,
 * including registration, ACF fields, and REST API filters.
 */

// Register Workout Post Type
function crnm_override_acf_workout_cpt() {
    // Only override if ACF created it
    if ( post_type_exists( 'workout' ) ) {
        unregister_post_type( 'workout' );
    }
  
    register_post_type( 'workout', [
        'labels' => [
          'name' => 'Workouts',
          'singular_name' => 'Workout',
          'menu_name' => 'Workouts',
          'all_items' => 'All Workouts',
          'edit_item' => 'Edit Workout',
          'view_item' => 'View Workout',
          'view_items' => 'View Workouts',
          'add_new_item' => 'Add New Workout',
          'add_new' => 'Add New Workout',
          'new_item' => 'New Workout'
        ],
        'public' => true,
        'show_in_rest' => true,
        'has_archive' => true,
        'supports' => ['revisions'],
        'rewrite' => ['slug' => 'workouts'],
        'capability_type' => ['workout', 'workouts'],
        'map_meta_cap' => true,
        'menu_icon' => 'dashicons-performance',
    ]);
}
add_action( 'init', 'crnm_override_acf_workout_cpt', 20 );
  
// Add custom CSS for the workout post type icon
function crnm_workout_icon_style() {
    ?>
    <style>
        #adminmenu .menu-icon-workout .wp-menu-image::before {
            color: #ff6b00 !important;
        }
        #adminmenu .menu-icon-workout:hover .wp-menu-image::before {
            color: #ff8533 !important;
        }
    </style>
    <?php
}
add_action('admin_head', 'crnm_workout_icon_style');

// Disable block editor for workout post type
add_filter('use_block_editor_for_post_type', function ($use_block_editor, $post_type) {
    if ($post_type === 'workout') {
        return false; // ❌ Turn off Gutenberg for Workout
    }
    return $use_block_editor;
}, 10, 2);
  
// Remove title and editor support
add_action('init', function () {
    remove_post_type_support('workout', 'title');
    remove_post_type_support('workout', 'editor');
});

// Add custom columns to the 'workout' CPT
function crnm_add_workout_columns($columns) {
    $new_columns = [];

    // Keep the checkbox
    if (isset($columns['cb'])) {
        $new_columns['cb'] = $columns['cb'];
    }

    // Add our custom columns
    // $new_columns['title']  = __('Workout Title');
    $new_columns['client'] = __('Client');
    $new_columns['workout_date']   = __('Workout Date');

    return $new_columns;
}
add_filter('manage_workout_posts_columns', 'crnm_add_workout_columns');

function crnm_render_workout_columns($column, $post_id) {
    if ($column === 'client') {
        $clientId = get_field('client', $post_id); // ACF Post Object
        if ($clientId) {
            echo esc_html(get_the_title($clientId));
        } else {
            echo '—';
        }

    } elseif ($column === 'workout_date') {
        $raw_date = get_field('date', $post_id); // Format: YYYY-MM-DD

        if ($raw_date) {
            // Convert to a human-friendly format, e.g., February 24, 2025
            $formatted_date = date_i18n('F j, Y', strtotime($raw_date));
            echo esc_html($formatted_date);
        } else {
            echo '—';
        }
    }
}
add_action('manage_workout_posts_custom_column', 'crnm_render_workout_columns', 10, 2);

// Handle REST API insert for workout post type
add_action('rest_after_insert_workout', function ($post, $request, $creating) {
    if (!$creating) return;

    $fields = $request->get_param('fields');

    if (!empty($fields)) {
        if (isset($fields['date'])) {
            update_field('date', $fields['date'], $post->ID);
        }

        if (isset($fields['client'])) {
            update_field('client', $fields['client'], $post->ID);
        }

        if (isset($fields['training']) && is_array($fields['training'])) {
            $formatted_training = [];

            foreach ($fields['training'] as $row) {
                $formatted_training[] = [
                    'routine' => isset($row['routine']) ? $row['routine'] : [],
                    'sets' => isset($row['sets']) ? $row['sets'] : '',
                    'reps' => isset($row['reps']) ? $row['reps'] : '',
                    'custom_reps' => isset($row['custom_reps']) ? $row['custom_reps'] : '',
                    'weight' => isset($row['weight']) ? $row['weight'] : '',
                    'description' => isset($row['description']) ? $row['description'] : '',
                    'rest_time' => isset($row['rest_time']) ? $row['rest_time'] : '',
                ];
            }

            update_field('training', $formatted_training, $post->ID);
        }
    }
}, 10, 3); 