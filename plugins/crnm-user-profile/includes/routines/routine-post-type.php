<?php

add_action( 'init', function() {
	register_post_type( 'routine', array(
	'labels' => array(
		'name' => 'Routines',
		'singular_name' => 'Routine',
		'menu_name' => 'Routines',
		'all_items' => 'All Routines',
		'edit_item' => 'Edit Routine',
		'view_item' => 'View Routine',
		'view_items' => 'View Routines',
		'add_new_item' => 'Add New Routine',
		'add_new' => 'Add New Routine',
		'new_item' => 'New Routine',
		'parent_item_colon' => 'Parent Routine:',
		'search_items' => 'Search Routines',
		'not_found' => 'No routines found',
		'not_found_in_trash' => 'No routines found in Trash',
		'archives' => 'Routine Archives',
		'attributes' => 'Routine Attributes',
		'insert_into_item' => 'Insert into routine',
		'uploaded_to_this_item' => 'Uploaded to this routine',
		'filter_items_list' => 'Filter routines list',
		'filter_by_date' => 'Filter routines by date',
		'items_list_navigation' => 'Routines list navigation',
		'items_list' => 'Routines list',
		'item_published' => 'Routine published.',
		'item_published_privately' => 'Routine published privately.',
		'item_reverted_to_draft' => 'Routine reverted to draft.',
		'item_scheduled' => 'Routine scheduled.',
		'item_updated' => 'Routine updated.',
		'item_link' => 'Routine Link',
		'item_link_description' => 'A link to a routine.',
	),
	'public' => true,
	'exclude_from_search' => true,
	'show_in_rest' => true,
	'rest_base' => 'routines',
	'rest_controller_class' => 'WP_REST_Posts_Controller',
	'capability_type' => ['routine', 'routines'],
	'map_meta_cap' => true,
	'menu_icon' => 'dashicons-index-card',
	'supports' => array(
		0 => 'title',
	),
	'taxonomies' => array(
		0 => 'post_tag',
	),
	'delete_with_user' => false,
) );
} );

// Add custom capability check for routines
// add_filter('rest_authorization_required_cap', function($cap, $post_type, $post_id, $user_id) {
//     if ($post_type === 'routine') {
//         // For administrators, allow all operations
//         if (user_can($user_id, 'administrator')) {
//             return true;
//         }
        
//         // For trainers with routine capabilities, allow access
//         if (user_can($user_id, 'edit_routines')) {
//             return true;
//         }
        
//         // For other users, use standard post capabilities
//         return $cap;
//     }
//     return $cap;
// }, 10, 4);

// Add custom authentication check for routines
// add_filter('rest_authentication_errors', function($result) {
//     // If a previous authentication check was applied, pass that result along
//     if (true === $result || is_wp_error($result)) {
//         return $result;
//     }
    
//     // If the user is an administrator, allow access
//     if (current_user_can('administrator')) {
//         return true;
//     }
    
//     // If the user is a trainer with routine capabilities, allow access
//     if (current_user_can('edit_routines')) {
//         return true;
//     }
    
//     return $result;
// });

add_action( 'init', function() {
	register_taxonomy( 'muscle', array(
	0 => 'routine',
), array(
	'labels' => array(
		'name' => 'Muscles',
		'singular_name' => 'Muscle',
		'menu_name' => 'Muscle',
		'all_items' => 'All Muscles',
		'edit_item' => 'Edit Muscle',
		'view_item' => 'View Muscle',
		'update_item' => 'Update Muscle',
		'add_new_item' => 'Add New Muscle',
		'new_item_name' => 'New Muscle Name',
		'parent_item' => 'Parent Muscle',
		'parent_item_colon' => 'Parent Muscle:',
		'search_items' => 'Search Muscle',
		'not_found' => 'No musle found',
		'no_terms' => 'No muscle',
		'filter_by_item' => 'Filter by muscle',
		'items_list_navigation' => 'Muscle list navigation',
		'items_list' => 'Muscle list',
		'back_to_items' => '← Go to muscle',
		'item_link' => 'Muscle Link',
		'item_link_description' => 'A link to a muscle',
	),
	'public' => true,
	'hierarchical' => true,
	'show_in_menu' => true,
	'show_in_rest' => true,
) );
} );

// Add custom fields for muscles
add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
	'key' => 'group_68373af0d3edd',
	'title' => 'Fields for muscles',
	'fields' => array(
		array(
			'key' => 'field_68373af1ec49c',
			'label' => 'Priority',
			'name' => 'priority',
			'aria-label' => '',
			'type' => 'number',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => 100,
			'min' => '',
			'max' => '',
			'allow_in_bindings' => 0,
			'placeholder' => '',
			'step' => '',
			'prepend' => '',
			'append' => '',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'taxonomy',
				'operator' => '==',
				'value' => 'muscle',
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
	'show_in_rest' => 0,
	'acfe_display_title' => '',
	'acfe_autosync' => '',
	'acfe_form' => 0,
	'acfe_meta' => array(
		'acfcloneindex' => array(
			'acfe_meta_key' => '',
			'acfe_meta_value' => '',
		),
	),
	'acfe_note' => '',
) );
} );




// Add custom CSS for the routine post type icon
function crnm_routine_icon_style() {
    ?>
    <style>
        #adminmenu .menu-icon-routine .wp-menu-image::before {
            color: #ff6b00 !important;
        }
        #adminmenu .menu-icon-routine:hover .wp-menu-image::before {
            color: #ff8533 !important;
        }
    </style>
    <?php
}
add_action('admin_head', 'crnm_routine_icon_style');

add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
	'key' => 'group_67cf96bf142a2',
	'title' => 'Routine Fields',
	'fields' => array(
		array(
			'key' => 'field_spanish_routine',
			'label' => 'Spanish',
			'name' => 'spanish',
			'aria-label' => '',
			'type' => 'text',
			'instructions' => 'Thies optional field is used to add a Spanish translation of the routine.',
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
		),
		array(
			'key' => 'field_67cf9d2c4e521',
			'label' => 'Muscle',
			'name' => 'muscle',
			'aria-label' => '',
			'type' => 'taxonomy',
			'instructions' => '',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'taxonomy' => 'muscle',
			'add_term' => 1,
			'save_terms' => 1,
			'load_terms' => 1,
			'return_format' => 'id',
			'field_type' => 'select',
			'allow_null' => 0,
			'acfe_bidirectional' => array(
				'acfe_bidirectional_enabled' => '0',
			),
			'acfe_settings' => '',
			'acfe_validate' => '',
			'acfe_permissions' => '',
			'allow_in_bindings' => 0,
			'bidirectional' => 0,
			'multiple' => 0,
			'bidirectional_target' => array(
			),
		),
		array(
			'key' => 'field_equipment_routine',
			'label' => 'Equipment',
			'name' => 'equipment',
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
				'bodyweight' => 'Bodyweight',
				'dumbbells' => 'Dumbbells',
				'barbell' => 'Barbell',
				'machine' => 'Machine',
				'cable' => 'Cable',
				'paraller_bars' => 'Paraller Bars',
				'pull_up_bar' => 'Pull Up Bar',
				'resistance_band' => 'Resistance Band',
				'other' => 'Other',
			),
			'default_value' => '',
			'allow_null' => 1,
			'multiple' => 0,
			'ui' => 0,
			'return_format' => 'value',
			'ajax' => 0,
			'placeholder' => '',
			'allow_in_bindings' => 0,
		),
		array(
			'key' => 'field_67cf96bfcb1ff',
			'label' => 'Description',
			'name' => 'description',
			'aria-label' => '',
			'type' => 'textarea',
			'instructions' => '',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'acfe_textarea_code' => 0,
			'maxlength' => '',
			'allow_in_bindings' => 0,
			'rows' => '',
			'placeholder' => '',
			'new_lines' => '',
		),
		array(
			'key' => 'field_67cf97adcb200',
			'label' => 'Image',
			'name' => 'image',
			'aria-label' => '',
			'type' => 'image',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'uploader' => '',
			'return_format' => 'array',
			'library' => 'all',
			'acfe_thumbnail' => 1,
			'min_width' => '',
			'min_height' => '',
			'min_size' => '',
			'max_width' => '',
			'max_height' => '',
			'max_size' => '',
			'mime_types' => '',
			'allow_in_bindings' => 0,
			'preview_size' => 'medium',
		),
		array(
			'key' => 'field_video_app',
			'label' => 'App Video',
			'name' => 'video',
			'aria-label' => '',
			'type' => 'url',
			'instructions' => 'Video URL for the app',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'allow_in_bindings' => 0,
			'placeholder' => '',
		),
		array(
			'key' => 'field_67cf97dbcb201',
			'label' => 'Video URL',
			'name' => 'video_url',
			'aria-label' => '',
			'type' => 'url',
			'instructions' => 'Youtube URL',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'allow_in_bindings' => 0,
			'placeholder' => '',
		),
		array(
			'key' => 'field_67cf9823cb202',
			'label' => 'Alt Image',
			'name' => 'alt_image',
			'aria-label' => '',
			'type' => 'image',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'uploader' => '',
			'return_format' => 'array',
			'library' => 'all',
			'acfe_thumbnail' => 0,
			'min_width' => '',
			'min_height' => '',
			'min_size' => '',
			'max_width' => '',
			'max_height' => '',
			'max_size' => '',
			'mime_types' => '',
			'allow_in_bindings' => 0,
			'preview_size' => 'medium',
		),
		array(
			'key' => 'field_67cf9850cb203',
			'label' => 'Alt Video URL',
			'name' => 'alt_video_url',
			'aria-label' => '',
			'type' => 'url',
			'instructions' => 'Youtube URL',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'acfe_settings' => '',
			'acfe_validate' => '',
			'acfe_permissions' => '',
			'allow_in_bindings' => 0,
			'placeholder' => '',
		),
		array(
			'key' => 'field_alternative_exercises',
			'label' => 'Alternative Exercises',
			'name' => 'alternative_exercises',
			'aria-label' => '',
			'type' => 'relationship',
			'instructions' => 'Select one or more alternative exercises that target the same muscle. Use when a client doesn\'t have access to the required equipment (e.g., machine, cable). Only routines with the same muscle will appear in the selector.',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'post_type' => array(
				0 => 'routine',
			),
			'post_status' => array(
				0 => 'publish',
			),
			'taxonomy' => '',
			'filters' => array(
				0 => 'search',
				1 => 'post_type',
			),
			'return_format' => 'object',
			'min' => 0,
			'max' => 0,
			'elements' => '',
			'bidirectional' => 0,
			'bidirectional_target' => array(),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'routine',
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
	'acfe_meta' => '',
	'acfe_note' => '',
) );
} );

/**
 * Restrict Alternative Exercises relationship field to only show routines
 * with the same muscle as the current routine.
 */
add_filter('acf/fields/relationship/query/name=alternative_exercises', 'crnm_filter_alternatives_by_same_muscle', 10, 3);
function crnm_filter_alternatives_by_same_muscle($args, $field, $post_id) {
	// Ensure we have a valid post ID (skip for new posts)
	if ( ! $post_id || ! is_numeric($post_id) ) {
		return $args;
	}
	// Get the current routine's muscle term
	$muscle_terms = wp_get_post_terms($post_id, 'muscle');
	if ( empty($muscle_terms) || is_wp_error($muscle_terms) ) {
		return $args;
	}
	$muscle_term_id = $muscle_terms[0]->term_id;

	// Only show routines with the same muscle
	$args['tax_query'] = array(
		array(
			'taxonomy' => 'muscle',
			'field'    => 'term_id',
			'terms'    => $muscle_term_id,
		),
	);

	// Exclude the current post so you can't select the same exercise as its own alternative
	$args['post__not_in'] = array_merge(
		isset($args['post__not_in']) ? (array) $args['post__not_in'] : array(),
		array( (int) $post_id )
	);

	return $args;
}

// Add custom columns to the 'routine' CPT
function crnm_add_routine_columns($columns) {
	$new_columns = [];

	// Keep the checkbox
	if (isset($columns['cb'])) {
			$new_columns['cb'] = $columns['cb'];
	}

	// Add our custom columns
	$new_columns['image'] = ''; // Empty label for image column
	// Remove the title column by not including it
	$new_columns['routine_details'] = __('Routine Details'); // Column for title and video URL
	$new_columns['spanish'] = __('Spanish');
	$new_columns['muscle'] = __('Muscle');
	$new_columns['equipment'] = __('Equipment');
	$new_columns['date'] = __('Date');

	return $new_columns;
}
add_filter('manage_routine_posts_columns', 'crnm_add_routine_columns');

// Add CSS to control column width
function crnm_routine_column_width_css() {
    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'routine') {
        echo '<style>
            .column-image { width: 90px !important; }
            .column-routine_details { width: 25% !important; }
            /* Hide row actions in the default title column */
            .column-title .row-actions { display: none !important; }
            /* Hide row actions in the image column */
            .column-image .row-actions { display: none !important; }
        </style>';
    }
}
add_action('admin_head', 'crnm_routine_column_width_css');

// Remove the the_title filter as it's causing HTML escaping issues
remove_filter('the_title', 'crnm_routine_title_column_content', 10);

function crnm_render_routine_columns($column, $post_id) {
	if ($column === 'image') {
		// Try to get the primary image
		$image = get_field('image', $post_id);
		
		// If primary image is not available, try the fallback image
		if (!$image) {
			$image = get_field('alt_image', $post_id);
		}
		
		// If both images are not available, use WordPress placeholder
		if (!$image) {
			$image = wp_get_attachment_image_src(0, 'thumbnail');
			$image_url = $image ? $image[0] : '';
		} else {
			$image_url = $image['url'];
		}
		
		// Output the image with specified dimensions
		if ($image_url) {
			echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr(get_the_title($post_id)) . '" style="max-width: 80px; max-height: 80px; width: auto; height: auto;">';
		} else {
			echo '—';
		}
	} elseif ($column === 'routine_details') {
		// Get the post title
		$title = get_the_title($post_id);
		
		// Get the video URL
		$video_url = get_field('video_url', $post_id);
		
		// Output the title with edit link
		$edit_link = get_edit_post_link($post_id);
		echo '<strong><a href="' . esc_url($edit_link) . '">' . esc_html($title) . '</a></strong>';
		
		// Output the video URL as a link if it exists
		if ($video_url) {
			echo '<br><a href="' . esc_url($video_url) . '" target="_blank" rel="noopener noreferrer">' . esc_html($video_url) . '</a>';
		} else {
			echo '<br><em>No video URL found</em>';
		}
		
		// Add row actions to this column
		$post = get_post($post_id);
		$actions = array();
		
		// Edit action
		$actions['edit'] = '<a href="' . esc_url(get_edit_post_link($post_id)) . '">' . __('Edit') . '</a>';
		
		// Quick Edit action
		$actions['inline hide-if-no-js'] = '<a href="#" class="editinline" aria-label="' . esc_attr(sprintf(__('Quick edit &#8220;%s&#8221; inline'), $title)) . '">' . __('Quick&nbsp;Edit') . '</a>';
		
		// Trash action
		$actions['trash'] = '<a href="' . esc_url(get_delete_post_link($post_id)) . '" class="submitdelete" aria-label="' . esc_attr(sprintf(__('Move &#8220;%s&#8221; to the Trash'), $title)) . '">' . __('Trash') . '</a>';
		
		// View action (only for published posts)
		if ($post->post_status === 'publish') {
			$actions['view'] = '<a href="' . esc_url(get_permalink($post_id)) . '" aria-label="' . esc_attr(sprintf(__('View &#8220;%s&#8221;'), $title)) . '" rel="bookmark">' . __('View') . '</a>';
		}
		
		// Output the row actions
		echo '<div class="row-actions visible">';
		echo implode(' | ', $actions);
		echo '</div>';
	} elseif ($column === 'muscle') {
			$muscle_terms = wp_get_post_terms($post_id, 'muscle');
			if (!empty($muscle_terms) && !is_wp_error($muscle_terms)) {
					$muscle_names = array_map(function($term) {
							return esc_html($term->name);
					}, $muscle_terms);
					echo implode(', ', $muscle_names);
			} else {
					echo '—';
			}
	} elseif ($column === 'spanish') {
			$spanish = get_field('spanish', $post_id);
			if ($spanish) {
					echo esc_html($spanish);
			} else {
					echo '—';
			}
	} elseif ($column === 'equipment') {
			$equipment = get_field('equipment', $post_id);
			if ($equipment) {
					// Get the label from the choices array
					$equipment_labels = array(
							'bodyweight' => 'Bodyweight',
							'dumbbells' => 'Dumbbells',
							'barbell' => 'Barbell',
							'machine' => 'Machine',
							'cable' => 'Cable',
							'paraller_bars' => 'Paraller Bars',
							'pull_up_bar' => 'Pull Up Bar',
							'resistance_band' => 'Resistance Band',
							'other' => 'Other',
					);
					$label = isset($equipment_labels[$equipment]) ? $equipment_labels[$equipment] : $equipment;
					echo esc_html($label);
			} else {
					echo '—';
			}
	} elseif ($column === 'date') {
			$raw_date = get_field('date', $post_id);
			if ($raw_date) {
					$formatted_date = date_i18n('F j, Y', strtotime($raw_date));
					echo esc_html($formatted_date);
			} else {
					echo '—';
			}
	}
}
add_action('manage_routine_posts_custom_column', 'crnm_render_routine_columns', 10, 2);

// Add filter dropdown for Muscle taxonomy
function crnm_add_muscle_filter() {
    global $typenow;
    
    // Only add filter for routine post type
    if ($typenow === 'routine') {
        $taxonomy = 'muscle';
        $current_muscle = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';
        
        $muscles = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
        ]);
        
        if (!empty($muscles) && !is_wp_error($muscles)) {
            echo '<select name="' . esc_attr($taxonomy) . '" id="' . esc_attr($taxonomy) . '" class="postform">';
            echo '<option value="">' . esc_html__('All Muscles', 'team-no-excuses') . '</option>';
            
            foreach ($muscles as $muscle) {
                echo '<option value="' . esc_attr($muscle->slug) . '" ' . 
                     selected($current_muscle, $muscle->slug, false) . '>' . 
                     esc_html($muscle->name) . '</option>';
            }
            
            echo '</select>';
        }
    }
}
add_action('restrict_manage_posts', 'crnm_add_muscle_filter');

// Handle REST API insert for routine
add_action('rest_after_insert_routine', function ($post, $request, $creating) {
	if (!$creating) return;

	$fields = $request->get_param('fields');

	if (!empty($fields)) {
		if (isset($fields['date'])) {
			update_field('date', $fields['date'], $post->ID);
		}

		if (isset($fields['muscle'])) {
			update_field('muscle', $fields['muscle'], $post->ID);
		}

		if (isset($fields['description'])) {
			update_field('description', $fields['description'], $post->ID);
		}

		if (isset($fields['equipment'])) {
			update_field('equipment', $fields['equipment'], $post->ID);
		}

		if (isset($fields['spanish'])) {
			update_field('spanish', $fields['spanish'], $post->ID);
		}
	}
}, 10, 3);

// Register the exercise field for the REST API
add_action('rest_api_init', function() {
    register_rest_field('routine', 'exercise', array(
        'get_callback' => function($post) {
            return get_field('exercise', $post['id']);
        },
        'update_callback' => function($value, $post) {
            update_field('exercise', $value, $post->ID);
        },
        'schema' => array(
            'description' => 'Exercise field for routines',
            'type' => 'string'
        )
    ));
});

// Customize REST API response for routine posts
add_filter('rest_prepare_routine', function($response, $post, $request) {

		// Get muscle term
		$muscle_terms = wp_get_post_terms($post->ID, 'muscle');
		$muscle = !empty($muscle_terms) ? $muscle_terms[0] : null;

		$filtered_acf = [];
            
		// Add description if it exists
		$description = get_field('description', $post->ID);
		if (isset($description)) {
				$filtered_acf['description'] = $description;
		}
		
		// Add equipment if it exists
		$equipment = get_field('equipment', $post->ID);
		if (isset($equipment)) {
				$filtered_acf['equipment'] = $equipment;
		}
		
		// Add image URL if it exists
		$image = get_field('image', $post->ID);
		if (isset($image) && is_array($image) && isset($image['url'])) {
				$filtered_acf['image'] = $image['url'];
		} elseif (isset($image) && is_string($image)) {
				$filtered_acf['image'] = $image;
		}
		
		// Add video URL if it exists
		$video_url = get_field('video', $post->ID);
		if (isset($video_url)) {
				$filtered_acf['video_url'] = $video_url;
		}
		
		// Add alt_image URL if it exists
		$alt_image = get_field('alt_image', $post->ID);
		if (isset($alt_image) && is_array($alt_image) && isset($alt_image['url'])) {
				$filtered_acf['alt_image'] = $alt_image['url'];
		} elseif (isset($alt_image) && is_string($alt_image)) {
				$filtered_acf['alt_image'] = $alt_image;
		}
		
		// Add alt_video_url if it exists
		$alt_video_url = get_field('alt_video_url', $post->ID);
		if (isset($alt_video_url)) {
				$filtered_acf['alt_video_url'] = $alt_video_url;
		}
		
		// Add spanish translation
		$spanish = get_field('spanish', $post->ID);

    $data = [
			'id' => $post->ID,
			'date' => get_the_date(),
			'slug' => get_post_field('post_name'),
			'type' => get_post_type(),
			'title' => get_the_title(),
			'spanish' => $spanish ?: '',
			'muscle' => [
				'id' => $muscle->term_id,
				'name' => $muscle->name,
				'slug' => $muscle->slug,
				'priority' => intval(get_field('priority', 'muscle_' . $muscle->term_id)),
			],
			'acf' => $filtered_acf
		];
    
    $response->set_data($data);
    return $response;
}, 10, 3);

// Auto-populate missing Muscle and Description fields for routine posts
add_action('save_post_routine', 'crnm_auto_populate_routine_fields', 20, 3);
add_action('acf/save_post', 'crnm_auto_populate_routine_fields_acf', 20, 1);

function crnm_auto_populate_routine_fields($post_id, $post, $update) {
    // Only run for routine posts
    if ($post->post_type !== 'routine') {
        return;
    }
    
    // Skip if this is a revision or autosave
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
        return;
    }
    
    // Skip if this is an update and we don't want to override existing data
    if ($update) {
        return;
    }
    
    crnm_set_default_routine_fields($post_id);
}

function crnm_auto_populate_routine_fields_acf($post_id) {
    // Only run for routine posts
    if (get_post_type($post_id) !== 'routine') {
        return;
    }
    
    // Skip if this is a revision or autosave
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
        return;
    }
    
    crnm_set_default_routine_fields($post_id);
}

function crnm_set_default_routine_fields($post_id) {
    $updated = false;
    
    // Check and set default muscle if empty
    $muscle = get_field('muscle', $post_id);
    if (empty($muscle)) {
        // Get the "tbd" muscle term
        $tbd_term = get_term_by('slug', 'tbd', 'muscle');
				$tbd_term_id = $tbd_term->term_id;
        
        if (isset($tbd_term_id)) {
            update_field('muscle', $tbd_term_id, $post_id);
            $updated = true;
            error_log("DEBUG: Set default muscle (TBD) for routine post ID: $post_id");
        }
    }
    
    // Check and set default description if empty
    $description = get_field('description', $post_id);
    if (empty($description)) {
        update_field('description', 'To be determined', $post_id);
        $updated = true;
        error_log("DEBUG: Set default description for routine post ID: $post_id");
    }
    
    if ($updated) {
        error_log("DEBUG: Auto-populated missing fields for routine post ID: $post_id");
    }
}

// Add Priority column to Muscle taxonomy
function crnm_add_muscle_priority_column($columns) {
    $new_columns = array();
    
    // Keep the checkbox column
    if (isset($columns['cb'])) {
        $new_columns['cb'] = $columns['cb'];
    }
    
    // Add our custom column after the name column
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'name') {
            $new_columns['priority'] = __('Priority');
        }
    }
    
    return $new_columns;
}
add_filter('manage_edit-muscle_columns', 'crnm_add_muscle_priority_column');

// Display Priority value in the custom column
function crnm_display_muscle_priority_column($content, $column_name, $term_id) {
    if ($column_name === 'priority') {
        $priority = get_field('priority', 'muscle_' . $term_id);
        return $priority ? esc_html($priority) : '—';
    }
    return $content;
}
add_filter('manage_muscle_custom_column', 'crnm_display_muscle_priority_column', 10, 3);
