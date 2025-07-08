<?php
/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package team-no-excuses
 * @since 1.0.0
 */


add_theme_support('wp-block-styles');

/**
 * Enqueue the CSS files.
 *
 * @since 1.0.0
 *
 * @return void
 */
function team_no_excuses_styles() {
	wp_enqueue_style(
		'team-no-excuses-style',
		get_stylesheet_uri(),
		[],
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_style(
		'crnm-venobox-css', get_theme_file_uri('assets/vendors/venobox/venobox.min.css'), [], '2.1.8'
	);

	wp_enqueue_style('crnm-tne-styles', get_theme_file_uri('assets/css/theme.css'));

	wp_enqueue_script(
		'crnm-venobox-js', get_theme_file_uri('assets/vendors/venobox/venobox.min.js'), ['jquery'], '2.1.8', true
	);

	wp_enqueue_script(
		'crnm-tne-script',
		get_theme_file_uri('assets/js/theme.js'),
		array('jquery', 'crnm-venobox-js'),
		'1.0.0',
		true
	);

	if (is_page('profile')) {
		wp_enqueue_style('wp-block-library'); // Load default block styles
	}

}
add_action( 'wp_enqueue_scripts', 'team_no_excuses_styles' );

/**
 * Registers an editor stylesheet for the theme.
 */
function wpdocs_theme_add_editor_styles() {
	add_editor_style( 'custom-editor-style.css' );
}
add_action( 'admin_init', 'wpdocs_theme_add_editor_styles' );


//####### Gutenberg Blocks with ACF

add_action('acf/init', 'my_acf_init');
function my_acf_init() {
    
    // check function exists
    if( function_exists('acf_register_block') ) {
        
        // register a gallery slick carousel block
        acf_register_block(array(
            'name'              => 'gallery-slick-carousel',
            'title'             => __('Gallery Slick Carousel'),
            'description'       => __('Gallery carousel using the Slick Carousel library.'),
            'render_callback'   => 'crnm_custom_block_render',
            'category'          => 'media',
            'icon'              => 'images-alt2',
            'keywords'          => array( 'gallery', 'carousel', 'media' ),
        ));

				// register an advanced button block
				acf_register_block(array(
						'name'              => 'advanced-button',
						'title'             => __('Advanced Button'),
						'description'       => __('The purpose of this block is to create a button with custom attributes.'),
						'render_callback'   => 'crnm_custom_block_render',
						'category'          => 'media',
						'icon'              => 'admin-links',
						'keywords'          => array( 'button', 'link', 'media' ),
				));

				acf_register_block_type(array(
						'name'              => 'exercise-card',
						'title'             => __('Exercise Card', 'tne-basica-plan'),
						'description'       => __('A card displaying exercise information.', 'tne-basica-plan'),
						'render_callback'   => 'crnm_custom_block_render',
						'category'          => 'formatting',
						'icon'              => 'dashicons-performance',
						'keywords'          => array('exercise', 'card', 'workout', 'fitness'),
						'supports'          => array(
								'align' => true,
								'mode' => true,
								'jsx' => true
						),
						'example'           => array(
								'attributes' => array(
										'mode' => 'preview',
										'data' => array(
												'name' => 'Bench Press',
												'muscle' => 'Chest, Triceps',
												'sets' => '3',
												'reps' => '8-10',
												'description' => 'A compound exercise that targets the chest, shoulders, and triceps.',
												'is_preview' => true
										)
								)
						),
				));


    }
}
function crnm_custom_block_render( $block ) {
    
	$slug = str_replace('acf/', '', $block['name']);
	
	if( file_exists( get_theme_file_path("/blocks/content-{$slug}.php") ) ) {
			include( get_theme_file_path("/blocks/content-{$slug}.php") );
	}
}



// Enqueue Slick Carousel Library
function crnm_enqueue_slick_assets() {
	if (!wp_script_is('slick-carousel', 'registered')) {
			wp_register_script('slick-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js', array('jquery'), '1.8.1', true);
			wp_register_style('slick-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css', array(), '1.8.1');
			wp_register_style('slick-carousel-theme', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css', array(), '1.8.1');
	}

	wp_enqueue_script('slick-carousel');
	wp_enqueue_style('slick-carousel');
	wp_enqueue_style('slick-carousel-theme');
}
add_action('enqueue_block_assets', 'crnm_enqueue_slick_assets');

/**
 * Enqueue exercise card block assets
 */
function crnm_exercise_card_block_assets() {
	// Get the file path for versioning
	$css_file_path = get_template_directory() . '/blocks/assets/css/exercise-card.css';
	$js_file_path = get_template_directory() . '/blocks/assets/js/exercise-card.js';
	
	// Check if the files exist in the theme directory
	$css_exists = file_exists($css_file_path);
	$js_exists = file_exists($js_file_path);
	
	// Register block styles
	wp_register_style(
			'crnm-exercise-card-style',
			get_template_directory_uri() . '/blocks/assets/css/exercise-card.css',
			array(),
			$css_exists ? filemtime($css_file_path) : '1.0.0'
	);

	// Register block script
	wp_register_script(
			'crnm-exercise-card-script',
			get_template_directory_uri() . '/blocks/assets/js/exercise-card.js',
			array('jquery'),
			$js_exists ? filemtime($js_file_path) : '1.0.0',
			true
	);
	
	// Enqueue assets
	wp_enqueue_style('crnm-exercise-card-style');
	wp_enqueue_script('crnm-exercise-card-script');
}
// Ensure assets are loaded in both front-end and editor
add_action('enqueue_block_assets', 'crnm_exercise_card_block_assets');
add_action('enqueue_block_editor_assets', 'crnm_exercise_card_block_assets');
