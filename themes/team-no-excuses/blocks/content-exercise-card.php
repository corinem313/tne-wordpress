<?php
/**
 * Exercise Card Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during backend preview render.
 * @param   int $post_id The post ID the block is rendering content against.
 *          This is either the post ID currently being displayed inside a query loop,
 *          or the post ID of the post hosting this block.
 * @param   array $context The context provided to the block by the post or its parent block.
 */

// Support for preview in the editor
$is_preview = $is_preview ?? false;
$example_data = isset($block['data']) ? $block['data'] : null;

// Create id attribute allowing for custom "anchor" value.
$id = 'crnm-exercise-card-' . $block['id'];
if (!empty($block['anchor'])) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'crnm-exercise-card animate'; // Add animate by default to ensure preview shows styling
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $className .= ' align' . $block['align'];
}

// Load values and assign defaults.
if ($is_preview && $example_data) {
    // Use example data for preview
    $exercise_title = $example_data['name'] ?? 'Exercise Title';
    $muscle_groups = $example_data['muscle'] ?? 'Muscle Groups';
    $sets = $example_data['sets'] ?? '3';
    $reps = $example_data['reps'] ?? '10-12';
    $description = $example_data['description'] ?? 'Exercise description goes here.';
    $video_url = '';
    $exercise_image = null;
} else {
    // Use ACF fields for normal display
    $exercise_title = get_field('name') ?: 'Exercise Title';
    $exercise_image = get_field('image');
    $muscle_groups = get_field('muscle') ?: 'Muscle Groups';
    $sets = get_field('sets') ?: '3';
    $reps = get_field('reps') ?: '10-12';
    $description = get_field('description') ?: 'Exercise description goes here.';
    $video_url = get_field('video_url');
}

// Preview image
$preview_image = '';
if ($exercise_image) {
    $preview_image = wp_get_attachment_image($exercise_image['ID'], 'medium');
} else {
    // Default placeholder for editor preview
    $preview_image = '<div style="background-color: #f0f0f0; height: 100%; display: flex; align-items: center; justify-content: center;">
        <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="24" height="24" fill="none"/>
            <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V5H19V19ZM13.96 12.29L11.21 15.83L9.25 13.47L6.5 17H17.5L13.96 12.29Z" fill="#888888"/>
        </svg>
    </div>';
}
?>

<div id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($className); ?>">
    <div class="exercise-img">
        <?php echo $preview_image; ?>
        <?php if ($video_url) : ?>
            <a href="<?php echo esc_url($video_url); ?>" class="video-link" target="_blank">
                <i class="fab fa-youtube"></i> Watch Demo
            </a>
        <?php endif; ?>
    </div>
    <div class="exercise-details">
        <h5><?php echo esc_html($exercise_title); ?></h5>
        <p><strong>Muscle:</strong> <?php echo esc_html($muscle_groups); ?></p>
        <p><strong>Sets:</strong> <?php echo esc_html($sets); ?></p>
        <p><strong>Reps:</strong> <?php echo esc_html($reps); ?></p>
        <p class="exercise-desc"><?php echo esc_html($description); ?></p>
    </div>
</div> 