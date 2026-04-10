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

add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
	'key' => 'group_6806653e658ab',
	'title' => 'Workout Fields V2',
	'fields' => array(
		array(
			'key' => 'field_6806653e66a10',
			'label' => 'Date',
			'name' => 'date',
			'aria-label' => '',
			'type' => 'date_picker',
			'instructions' => '',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'display_format' => 'F j, Y',
			'return_format' => 'm/d/Y',
			'first_day' => 1,
			'allow_in_bindings' => 0,
		),
		array(
			'key' => 'field_6806653e66a16',
			'label' => 'Time',
			'name' => 'time',
			'aria-label' => '',
			'type' => 'select',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'choices' => array(
				'4:00AM' => '4:00AM',
				'4:30AM' => '4:30AM',
				'5:00AM' => '5:00AM',
				'5:30AM' => '5:30AM',
				'6:00AM' => '6:00AM',
				'6:30AM' => '6:30AM',
				'7:00 AM' => '7:00 AM',
				'7:30 AM' => '7:30 AM',
				'8:00 AM' => '8:00 AM',
				'8:30 AM' => '8:30 AM',
				'9:00 AM' => '9:00 AM',
				'9:30 AM' => '9:30 AM',
				'10:00 AM' => '10:00 AM',
				'10:30 AM' => '10:30 AM',
				'11:00 AM' => '11:00 AM',
				'11:30 AM' => '11:30 AM',
				'12:00 PM' => '12:00 PM',
				'12:30 PM' => '12:30 PM',
				'1:00 PM' => '1:00 PM',
				'1:30 PM' => '1:30 PM',
				'2:00 PM' => '2:00 PM',
				'2:30 PM' => '2:30 PM',
				'3:00 PM' => '3:00 PM',
				'3:30 PM' => '3:30 PM',
				'4:00 PM' => '4:00 PM',
				'4:30 PM' => '4:30 PM',
				'5:00 PM' => '5:00 PM',
				'5:30 PM' => '5:30 PM',
				'6:00 PM' => '6:00 PM',
				'6:30 PM' => '6:30 PM',
				'7:00 PM' => '7:00 PM',
				'7:30 PM' => '7:30 PM',
				'8:00 PM' => '8:00 PM',
				'8:30 PM' => '8:30 PM',
				'9:00 PM' => '9:00 PM',
				'9:30 PM' => '9:30 PM',
				'10:00 PM' => '10:00 PM',
				'10:30 PM' => '10:30 PM',
				'11:00 PM' => '11:00 PM',
				'11:30 PM' => '11:30 PM',
			),
			'default_value' => '',
			'return_format' => 'value',
			'multiple' => 0,
			'acfe_settings' => '',
			'acfe_validate' => '',
			'allow_null' => 1,
			'acfe_permissions' => '',
			'allow_in_bindings' => 0,
			'ui' => 0,
			'ajax' => 0,
			'placeholder' => '',
			'allow_custom' => 0,
			'search_placeholder' => '',
		),
		array(
			'key' => 'field_6806653e66a13',
			'label' => 'Client',
			'name' => 'client',
			'aria-label' => '',
			'type' => 'post_object',
			'instructions' => '',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'post_type' => array(
				0 => 'crnm_user_profile',
			),
			'post_status' => array(
				0 => 'publish',
			),
			'taxonomy' => '',
			'return_format' => 'id',
			'multiple' => 0,
			'save_custom' => 0,
			'save_post_status' => 'publish',
			'acfe_bidirectional' => array(
				'acfe_bidirectional_enabled' => '0',
			),
			'acfe_settings' => '',
			'acfe_validate' => '',
			'allow_null' => 0,
			'acfe_permissions' => '',
			'allow_in_bindings' => 0,
			'bidirectional' => 0,
			'ui' => 1,
			'bidirectional_target' => array(
			),
			'save_post_type' => '',
		),
		array(
			'key' => 'field_6806653e67e20',
			'label' => 'Completed',
			'name' => 'completed',
			'aria-label' => '',
			'type' => 'true_false',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'message' => '',
			'default_value' => 0,
			'ui' => 1,
			'ui_on_text' => '',
			'ui_off_text' => '',
		),
		array(
			'key' => 'field_6835d2e9ad225',
			'label' => 'In Person',
			'name' => 'in_person',
			'aria-label' => '',
			'type' => 'true_false',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'message' => '',
			'default_value' => 0,
			'acfe_settings' => '',
			'acfe_validate' => '',
			'acfe_permissions' => '',
			'allow_in_bindings' => 0,
			'ui_on_text' => '',
			'ui_off_text' => '',
			'ui' => 1,
		),
		array(
			'key' => 'field_6835d2fbad226',
			'label' => 'Muscles',
			'name' => 'muscles',
			'aria-label' => '',
			'type' => 'taxonomy',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => array(
				array(
					array(
						'field' => 'field_6835d2e9ad225',
						'operator' => '==',
						'value' => '1',
					),
				),
			),
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'taxonomy' => 'muscle',
			'add_term' => 1,
			'save_terms' => 0,
			'load_terms' => 0,
			'return_format' => 'object',
			'field_type' => 'checkbox',
			'acfe_bidirectional' => array(
				'acfe_bidirectional_enabled' => '0',
			),
			'acfe_settings' => '',
			'acfe_validate' => '',
			'acfe_permissions' => '',
			'allow_in_bindings' => 0,
			'bidirectional' => 0,
			'multiple' => 0,
			'allow_null' => 0,
			'bidirectional_target' => array(
			),
		),
		array(
			'key' => 'field_6806653e66a15',
			'label' => 'Training',
			'name' => 'training',
			'aria-label' => '',
			'type' => 'repeater',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'acfe_repeater_stylised_button' => 1,
			'layout' => 'row',
			'pagination' => 0,
			'acfe_settings' => '',
			'min' => 0,
			'max' => 0,
			'acfe_permissions' => '',
			'collapsed' => '',
			'button_label' => 'Add Routine',
			'rows_per_page' => 20,
			'sub_fields' => array(
				array(
					'key' => 'field_68066604d1e20',
					'label' => 'Routine',
					'name' => 'routine',
					'aria-label' => '',
					'type' => 'repeater',
					'instructions' => 'You can add multiple routines for supersets!',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'acfe_repeater_stylised_button' => 1,
					'layout' => 'row',
					'acfe_settings' => '',
					'min' => 0,
					'max' => 0,
					'acfe_permissions' => '',
					'collapsed' => '',
					'button_label' => 'Add Exercise',
					'rows_per_page' => 20,
					'sub_fields' => array(
						array(
							'key' => 'field_6806653e67e0d',
							'label' => 'Exercise',
							'name' => 'exercise',
							'aria-label' => '',
							'type' => 'post_object',
							'instructions' => '',
							'required' => 0,
							'conditional_logic' => 0,
							'wrapper' => array(
								'width' => '50',
								'class' => '',
								'id' => '',
							),
							'acfe_permissions' => '',
							'post_type' => array(
								0 => 'routine',
							),
							'post_status' => array(
								0 => 'publish',
							),
							'taxonomy' => '',
							'return_format' => 'id',
							'multiple' => 0,
							'save_custom' => 1,
							'save_post_type' => 'routine',
							'save_post_status' => 'publish',
							'acfe_bidirectional' => array(
								'acfe_bidirectional_enabled' => '0',
							),
							'acfe_settings' => '',
							'acfe_validate' => '',
							'allow_null' => 0,
							'allow_in_bindings' => 0,
							'bidirectional' => 0,
							'ui' => 1,
							'bidirectional_target' => array(
							),
							'parent_repeater' => 'field_68066604d1e20',
						),
						array(
							'key' => 'field_6806653e67e1a',
							'label' => 'Weight',
							'name' => 'weight',
							'aria-label' => '',
							'type' => 'text',
							'instructions' => '',
							'required' => 0,
							'conditional_logic' => 0,
							'wrapper' => array(
								'width' => '50',
								'class' => '',
								'id' => '',
							),
							'acfe_permissions' => '',
							'default_value' => '',
							'acfe_settings' => '',
							'acfe_validate' => '',
							'maxlength' => '',
							'allow_in_bindings' => 0,
							'placeholder' => '',
							'prepend' => '',
							'append' => '',
							'parent_repeater' => 'field_68066604d1e20',
						),
						array(
							'key' => 'field_6806653e67e14',
							'label' => 'Reps',
							'name' => 'reps',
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
							'acfe_permissions' => '',
							'choices' => array(
								5 => '5',
								8 => '8',
								10 => '10',
								12 => '12',
								15 => '15',
								20 => '20',
								25 => '25',
								30 => '30',
								'custom' => 'custom',
							),
							'default_value' => 15,
							'return_format' => 'value',
							'multiple' => 0,
							'acfe_settings' => '',
							'acfe_validate' => '',
							'allow_null' => 0,
							'allow_in_bindings' => 0,
							'ui' => 0,
							'ajax' => 0,
							'placeholder' => '',
							'allow_custom' => 0,
							'search_placeholder' => '',
							'parent_repeater' => 'field_68066604d1e20',
						),
						array(
							'key' => 'field_6806653e67e17',
							'label' => 'Custom Reps',
							'name' => 'custom_reps',
							'aria-label' => '',
							'type' => 'number',
							'instructions' => '',
							'required' => 0,
							'conditional_logic' => array(
								array(
									array(
										'field' => 'field_6806653e67e14',
										'operator' => '==',
										'value' => 'custom',
									),
								),
							),
							'wrapper' => array(
								'width' => '50',
								'class' => '',
								'id' => '',
							),
							'acfe_permissions' => '',
							'default_value' => '',
							'acfe_settings' => '',
							'acfe_validate' => '',
							'min' => '',
							'max' => '',
							'allow_in_bindings' => 0,
							'placeholder' => '',
							'step' => '',
							'prepend' => '',
							'append' => '',
							'parent_repeater' => 'field_68066604d1e20',
						),
					),
					'parent_repeater' => 'field_6806653e66a15',
				),
				array(
					'key' => 'field_6806653e67e11',
					'label' => 'Sets',
					'name' => 'sets',
					'aria-label' => '',
					'type' => 'select',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'choices' => array(
						1 => '1',
						2 => '2',
						3 => '3',
						4 => '4',
						5 => '5',
						6 => '6',
						7 => '7',
						8 => '8',
					),
					'default_value' => 4,
					'return_format' => 'value',
					'multiple' => 0,
					'acfe_settings' => '',
					'acfe_validate' => '',
					'allow_null' => 0,
					'acfe_permissions' => '',
					'allow_in_bindings' => 0,
					'ui' => 0,
					'ajax' => 0,
					'placeholder' => '',
					'allow_custom' => 0,
					'search_placeholder' => '',
					'parent_repeater' => 'field_6806653e66a15',
				),
				array(
					'key' => 'field_6806653e67e1c',
					'label' => 'Description',
					'name' => 'description',
					'aria-label' => '',
					'type' => 'textarea',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'acfe_textarea_code' => 0,
					'acfe_settings' => '',
					'acfe_validate' => '',
					'maxlength' => '',
					'acfe_permissions' => '',
					'allow_in_bindings' => 0,
					'rows' => 3,
					'placeholder' => '',
					'new_lines' => '',
					'parent_repeater' => 'field_6806653e66a15',
				),
				array(
					'key' => 'field_6806653e67e1f',
					'label' => 'Rest Time',
					'name' => 'rest_time',
					'aria-label' => '',
					'type' => 'text',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'maxlength' => '',
					'allow_in_bindings' => 0,
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'parent_repeater' => 'field_6806653e66a15',
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'workout',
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
	'acfe_permissions' => '',
	'acfe_form' => 1,
	'acfe_meta' => array(
		'acfcloneindex' => array(
			'acfe_meta_key' => '',
			'acfe_meta_value' => '',
		),
	),
	'acfe_note' => '',
) );
} );



  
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
    $new_columns['workout_time']   = __('Time');
    $new_columns['completed'] = __('Completed');
    $new_columns['in_person'] = __('In Person');
    $new_columns['trainer'] = __('Trainer');

    return $new_columns;
}
add_filter('manage_workout_posts_columns', 'crnm_add_workout_columns');

function crnm_render_workout_columns($column, $post_id) {
    if ($column === 'client') {
        $clientId = get_field('client', $post_id); // ACF Post Object
        if ($clientId) {
            $edit_link = get_edit_post_link($post_id);
            echo '<a href="' . esc_url($edit_link) . '"><strong>' . esc_html(get_the_title($clientId)) . '</strong></a>';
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
    } elseif ($column === 'workout_time') {
        $time = get_field('time', $post_id);
        echo $time ? esc_html($time) : '—';
    } elseif ($column === 'completed') {
        $completed = get_field('completed', $post_id);
        echo $completed ? '✓' : '—';
    } elseif ($column === 'in_person') {
        $in_person = get_field('in_person', $post_id);
        echo $in_person ? 'In Person' : 'Remote';
    } elseif ($column === 'trainer') {
        $author_id = get_post_field('post_author', $post_id);
        $author = get_user_by('id', $author_id);
        
        if ($author && in_array('trainer', (array) $author->roles)) {
            echo esc_html($author->display_name);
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
            
            // Update post date based on ACF date field
            $workout_date = $fields['date'];
            if ($workout_date) {
                // Convert the date to proper format for WordPress
                // ACF date field returns format: m/d/Y (e.g., "12/25/2024")
                $date_parts = explode('/', $workout_date);
                if (count($date_parts) === 3) {
                    $month = $date_parts[0];
                    $day = $date_parts[1];
                    $year = $date_parts[2];
                    
                    // Create MySQL datetime format
                    $post_date = sprintf('%04d-%02d-%02d 00:00:00', $year, $month, $day);
                    $post_date_gmt = get_gmt_from_date($post_date);
                    
                    // Determine if this is a future date
                    $current_time = current_time('timestamp');
                    $workout_timestamp = strtotime($post_date);
                    $is_future = $workout_timestamp > $current_time;
                    
                    // Set appropriate post status
                    $post_status = $is_future ? 'future' : 'publish';
                    
                    // Update the post date and status
                    $result = wp_update_post(array(
                        'ID' => $post->ID,
                        'post_date' => $post_date,
                        'post_date_gmt' => $post_date_gmt,
                        'post_status' => $post_status,
                        'edit_date' => true
                    ));
                    
                    if (is_wp_error($result)) {
                        error_log("CRNM REST API Workout Date Update Error: " . $result->get_error_message());
                    }
                }
            }
        }

        if (isset($fields['client'])) {
            update_field('client', $fields['client'], $post->ID);
        }

        if (isset($fields['completed'])) {
            update_field('completed', $fields['completed'], $post->ID);
        }

        if (isset($fields['in_person'])) {
            update_field('in_person', $fields['in_person'], $post->ID);
        }

        if (isset($fields['muscles'])) {
            update_field('muscles', $fields['muscles'], $post->ID);
        }

        if (isset($fields['time'])) {
            update_field('time', $fields['time'], $post->ID);
        }

        if (isset($fields['training']) && is_array($fields['training'])) {
            $formatted_training = [];
            foreach ($fields['training'] as $row) {
                $formatted_training[] = [
                    'routine' => array_map(function($item) {
                        return [
                            'exercise'    => $item['exercise'] ?? 0,
                            'weight'      => $item['weight'] ?? '',
                            'reps'        => $item['reps'] ?? '',
                            'custom_reps' => $item['custom_reps'] ?? '',
                        ];
                    }, $row['routine'] ?? []),
                    'sets'        => $row['sets'] ?? '',
                    'description' => $row['description'] ?? '',
                    'rest_time'   => $row['rest_time'] ?? '',
                ];
            }
            update_field('training', $formatted_training, $post->ID);
        }
    }
    
    // Trigger notification after all fields are saved
    error_log("REST API: Triggering notification for post ID: " . $post->ID);
    trigger_workout_notification($post->ID);
}, 10, 3);


/**
 * Customize REST API response for workout posts
 */
add_filter('rest_prepare_workout', function( $response, $post, $request ) {
    // Build our custom payload matching v2 format
		$theMuscles = [];
		$muscles = get_field('muscles', $post->ID);
		if (is_array($muscles)) {
			foreach ($muscles as $muscle) {
				$theMuscles[] = array(
					'id' => $muscle->term_id,
					'name' => $muscle->name,
					'slug' => $muscle->slug,
					'priority' => intval(get_field('priority', 'muscle_' . $muscle->term_id)),
				);
			}
		}
    $data = [
        'date'     => get_field('date', $post->ID),
        'time'     => get_field('time', $post->ID),
        'client'   => get_field('client', $post->ID),
        'training' => [],
				'completed' => get_field('completed', $post->ID) ?: false,
				'in_person' => get_field('in_person', $post->ID) ?: false,
				'muscles' => $theMuscles,
        'id'       => $post->ID,
    ];

    $rows = get_field('training', $post->ID) ?: [];
    $expanded_training = [];
    foreach ( $rows as $training_item ) {
        $expanded_routines = [];
        
        // Skip if routine array is empty
        if ( isset( $training_item['routine'] ) && is_array( $training_item['routine'] ) && !empty( $training_item['routine'] ) ) {
            foreach ( $training_item['routine'] as $routine_item ) {
                $exercise_id = $routine_item['exercise'];
                $exercise_post = get_post( $exercise_id );
                $exercise_title = $exercise_post ? $exercise_post->post_title : '';
                $exercise_description = $exercise_post ? get_field('description', $exercise_id) : '';
                
                // Skip exercises with empty/null descriptions
                if ( empty( $exercise_description ) || is_null( $exercise_description ) ) {
                    continue;
                }
                
                $muscle_terms = $exercise_post ? wp_get_post_terms( $exercise_id, 'muscle' ) : [];
                $muscle = ! empty( $muscle_terms ) ? $muscle_terms[0]->name : '';
                $muscle_id = ! empty( $muscle_terms ) ? $muscle_terms[0]->term_id : 0;
                $expanded_routines[] = [
                    'exercise'    => $exercise_title,
                    'exerciseId'  => $exercise_id,
                    'description' => $exercise_description,
                    'muscle'      => $muscle,
                    'muscleId'    => $muscle_id,
                    'weight'      => $routine_item['weight'] ?? '',
                    'reps'        => $routine_item['reps'] ?? '',
                    'custom_reps' => $routine_item['custom_reps'] ?? '',
                ];
            }
        }
        
        // Only add routine to training if it has valid exercises
        if ( !empty( $expanded_routines ) ) {
            $expanded_training[] = [
                'routine'     => $expanded_routines,
                'sets'        => $training_item['sets'] ?? '',
                'description' => $training_item['description'] ?? '',
                'rest_time'   => $training_item['rest_time'] ?? '',
            ];
        }
    }
    $data['training'] = $expanded_training;

    // Override the response data
    $response->set_data( $data );
    return $response;
}, 10, 3);

/**
 * Trigger notification when a workout is created
 */
function trigger_workout_notification($post_id) {
	// Check if this is an autosave or a revision
	if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
		error_log("THIS IS AN AUTOSAVE OR A REVISION");
		return;
	}
	
	// Only trigger for workout post type
	if (get_post_type($post_id) !== 'workout') {
		error_log("THIS IS NOT A WORKOUT POST TYPE");
		return;
	}
	
	// Check if this is a new post (not an update) by looking at post date vs current time
	$post = get_post($post_id);
	if (!$post || !in_array($post->post_status, ['publish', 'future'])) {
		error_log("THIS IS NOT A NEW POST");
		return;
	}
	
	$post_date = strtotime($post->post_date);
	$current_time = current_time('timestamp');
	$time_diff = $current_time - $post_date;
	
	// If the post was created more than 5 minutes ago, it's likely an update
	if ($time_diff > 300) {
		error_log("THIS IS NOT A NEW POST");
		return;
	}

	// Get workout details
	$client_id = get_field('client', $post_id);
	// Get the client WordPress user ID by the email ACF field
	$client_email = get_field('email', $client_id);
	$client_wp_user_id = null;
	if ($client_email) {
		$client_user = get_user_by('email', $client_email);
		if ($client_user) {
			$client_wp_user_id = $client_user->ID;
		}
	}
	$workout_date = get_field('date', $post_id);
	$workout_time = get_field('time', $post_id);
	
	// Build notification message with date and optional time
	$notification_message = "Your trainer has scheduled a workout for $workout_date";
	if ($workout_time) {
		$notification_message .= " at $workout_time";
	}

	// Get client's device token
	$device_token = get_user_meta($client_wp_user_id, 'device_token', true);
	
	if ($client_wp_user_id) {
			// Send notification to client via CloudFlare Worker
			$payload = array(
					'clientId' => (string) $client_wp_user_id,
					'message' => $notification_message,
					'badge' => 1,
					'notificationType' => 'new_workout',
					'postId' => (string) $post_id
			);

			// Log to a specific file for easier tracking
			error_log("Sending notification to client: " . var_export($payload, true));
			
			tne_notify_worker(CLOUDFLARE_WORKER_URL, $payload);
	}
}
// Note: Notification is triggered directly in rest_after_insert_workout hook for REST API requests


/**
 * Store the old completed value before ACF updates it
 * This allows us to detect when the value changes from false to true
 */
function store_old_completed_value($value, $post_id, $field) {
	// Only for the completed field on workout posts
	if ($field['name'] !== 'completed' || get_post_type($post_id) !== 'workout') {
		return $value;
	}
	
	// Store the old value in a transient for comparison
	// Use a string key to distinguish between "not set" and "false"
	$old_value = (bool) get_post_meta($post_id, 'completed', true);
	$new_value = (bool) $value;
	
	// Log when this function is triggered
	error_log(sprintf(
		'[store_old_completed_value] Triggered for post ID: %d | Old value: %s | New value: %s | Field: %s',
		$post_id,
		$old_value ? 'true' : 'false',
		$new_value ? 'true' : 'false',
		$field['name']
	));
	
	set_transient('workout_completed_old_' . $post_id, $old_value ? '1' : '0', 60); // Expire in 60 seconds
	set_transient('workout_completed_set_' . $post_id, true, 60); // Flag that we've set it
	
	error_log(sprintf('[store_old_completed_value] Stored old value and triggering notification check for post ID: %d', $post_id));
	
	// Trigger notification check directly on shutdown (after ACF has finished saving)
	// This works for both admin updates and REST API updates
	// We use shutdown to ensure ACF has saved the new value to the database
	// Pass old_value directly, but read new_value from database to ensure it's saved
	add_action('shutdown', function() use ($post_id, $old_value) {
		error_log(sprintf('[store_old_completed_value] Shutdown hook - calling notification function directly for post ID: %d', $post_id));
		// Read the new value from database (ACF should have saved it by now)
		$new_value = (bool) get_field('completed', $post_id);
		trigger_workout_completion_notification($post_id, $old_value, $new_value);
	}, 999);
	
	return $value;
}
add_filter('acf/update_value/name=completed', 'store_old_completed_value', 5, 3);

/**
 * Trigger notification when a workout is completed
 * 
 * @param int $post_id The workout post ID
 * @param bool|null $old_value Optional: The old completed value (if provided, skips transient lookup)
 * @param bool|null $new_value Optional: The new completed value (if provided, skips database lookup)
 */
function trigger_workout_completion_notification($post_id, $old_value = null, $new_value = null) {
	error_log(sprintf('[trigger_workout_completion_notification] Function triggered for post ID: %d', $post_id));
	
	// Only trigger for workout posts
	$post_type = get_post_type($post_id);
	if ($post_type !== 'workout') {
		error_log(sprintf('[trigger_workout_completion_notification] Skipping - post type is "%s", not "workout"', $post_type));
		return;
	}
	
	// Get old and new values - use provided parameters or fall back to transients/database
	if ($old_value !== null && $new_value !== null) {
		// Values provided directly (from store_old_completed_value)
		$was_completed = (bool) $old_value;
		$completed = (bool) $new_value;
		
		error_log(sprintf('[trigger_workout_completion_notification] Using provided values - old: %s, new: %s', $was_completed ? 'true' : 'false', $completed ? 'true' : 'false'));
		
		// Clean up transients if they exist
		delete_transient('workout_completed_old_' . $post_id);
		delete_transient('workout_completed_set_' . $post_id);
	} else {
		// Fall back to transient lookup (for acf/save_post hook)
		$was_set = get_transient('workout_completed_set_' . $post_id);
		
		if ($was_set) {
			// Get the old value we stored before the update
			$was_completed = get_transient('workout_completed_old_' . $post_id) === '1';
			
			error_log(sprintf('[trigger_workout_completion_notification] Transient found - old value was: %s', $was_completed ? 'true' : 'false'));
			
			// Clean up the transients
			delete_transient('workout_completed_old_' . $post_id);
			delete_transient('workout_completed_set_' . $post_id);
		} else {
			// The completed field wasn't updated in this save operation, so skip
			error_log('[trigger_workout_completion_notification] Skipping - completed field was not updated in this save operation');
			return;
		}
		
		// Get the new value (already saved by ACF at this point)
		$completed = (bool) get_field('completed', $post_id);
	}
	
	error_log(sprintf(
		'[trigger_workout_completion_notification] Comparing values - was_completed: %s, now_completed: %s',
		$was_completed ? 'true' : 'false',
		$completed ? 'true' : 'false'
	));
	
	// Only trigger if workout was just marked as completed (was false, now true)
	if ($completed && !$was_completed) {
		error_log('[trigger_workout_completion_notification] Condition met - workout was just marked as completed');
			// Get trainer ID from client
			$client_id = get_field('client', $post_id);
			$trainer_id = get_field('trainer', $client_id);
			// Get the trainer WordPress user ID by the email ACF field
			$trainer_wp_user_id = null;
			if ($trainer_id) {
				$trainer_email = get_field('email', $trainer_id);
				if ($trainer_email) {
					$trainer_user = get_user_by('email', $trainer_email);
					if ($trainer_user) {
						$trainer_wp_user_id = $trainer_user->ID;
					}
				}
			}
			
			// Get trainer's device token
			$device_token = get_user_meta($trainer_wp_user_id, 'device_token', true);
			
			if ($trainer_wp_user_id) {
					// Get client name
					$client_name = get_the_title($client_id);
					
					error_log(sprintf(
						'[trigger_workout_completion_notification] Preparing notification - Trainer ID: %d, Client: %s (ID: %d)',
						$trainer_wp_user_id,
						$client_name,
						$client_id
					));
					
					// Send notification to trainer via CloudFlare Worker
					$payload = array(
							'clientId' => (string) $trainer_wp_user_id,
							'message' => "$client_name has completed their workout",
							'badge' => 1,
							'notificationType' => 'workout_completed',
							'postId' => (string) $post_id
					);
					
					// Log to a specific file for easier tracking
					$log_message = "[" . date('Y-m-d H:i:s') . "] Payload Workout Completion Notification: " . var_export($payload, true) . "\n";
					file_put_contents(WP_CONTENT_DIR . '/tne-notifications.log', $log_message, FILE_APPEND | LOCK_EX);
					
					error_log('[trigger_workout_completion_notification] Sending notification via CloudFlare Worker');
					tne_notify_worker(CLOUDFLARE_WORKER_URL, $payload);
			} else {
				error_log('[trigger_workout_completion_notification] Skipping notification - trainer_wp_user_id not found');
			}
	} else {
		error_log('[trigger_workout_completion_notification] Condition not met - notification will not be sent');
	}
}
// Note: trigger_workout_completion_notification is called directly from store_old_completed_value
// via shutdown hook, so no action hooks are needed here

/**
 * Update workout post date based on ACF date field
 */
function crnm_update_workout_post_date($post_id) {
    // Only process workout posts
    if (get_post_type($post_id) !== 'workout') {
        return;
    }
    
    // Get the date field value
    $workout_date = get_field('date', $post_id);
    
    if ($workout_date) {
        // Handle different possible date formats
        $post_date = null;
        
        // Try different date parsing approaches
        if (strpos($workout_date, '/') !== false) {
            // Format: m/d/Y (e.g., "10/20/2025")
            $date_parts = explode('/', $workout_date);
            if (count($date_parts) === 3) {
                $month = $date_parts[0];
                $day = $date_parts[1];
                $year = $date_parts[2];
                $post_date = sprintf('%04d-%02d-%02d 00:00:00', $year, $month, $day);
            }
        } elseif (strpos($workout_date, '-') !== false) {
            // Format: Y-m-d (e.g., "2025-10-20")
            $post_date = $workout_date . ' 00:00:00';
        } else {
            // Try strtotime as fallback
            $timestamp = strtotime($workout_date);
            if ($timestamp !== false) {
                $post_date = date('Y-m-d H:i:s', $timestamp);
            }
        }
        
        if ($post_date) {
            $post_date_gmt = get_gmt_from_date($post_date);
            
            // Determine if this is a future date
            $current_time = current_time('timestamp');
            $workout_timestamp = strtotime($post_date);
            $is_future = $workout_timestamp > $current_time;
            
            // Set appropriate post status
            $post_status = $is_future ? 'future' : 'publish';
            
            // Update the post date and status
            $update_data = array(
                'ID' => $post_id,
                'post_date' => $post_date,
                'post_date_gmt' => $post_date_gmt,
                'post_status' => $post_status,
                'edit_date' => true
            );
            
            $result = wp_update_post($update_data);
            
            if (is_wp_error($result)) {
                error_log("CRNM Workout Date Update Error: " . $result->get_error_message());
            }
        }
    }
}
add_action('acf/save_post', 'crnm_update_workout_post_date', 5, 1);

// Also hook into wp_insert_post to catch any cases where ACF save_post might not fire
add_action('wp_insert_post', 'crnm_update_workout_post_date_on_insert', 10, 3);

/**
 * Update workout post date on post insert/update
 */
function crnm_update_workout_post_date_on_insert($post_id, $post, $update) {
    // Only process workout posts and only on creation (not updates to avoid conflicts)
    if (get_post_type($post_id) !== 'workout' || $update) {
        return;
    }
    
    // Small delay to ensure ACF fields are saved
    wp_schedule_single_event(time() + 1, 'crnm_delayed_workout_date_update', array($post_id));
}

// Handle the delayed update
add_action('crnm_delayed_workout_date_update', 'crnm_update_workout_post_date');