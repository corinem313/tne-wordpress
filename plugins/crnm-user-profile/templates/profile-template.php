<?php
$user_id = get_query_var('user_profile');

if (!is_user_logged_in() || (get_current_user_id() != $user_id && current_user_can('administrator'))) {
    wp_redirect(home_url());
    exit;
}

require_once CRNM_UP_PATH . 'includes/helpers.php';
$user_profile = crnm_get_full_user_profile($user_id);

if (!$user_profile) {
    wp_redirect(home_url());
    exit;
}

add_filter('show_admin_bar', '__return_false');

// Load dependencies
// get_header(); // safe to call: still loads wp_head() and enqueued scripts/styles
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-margins">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?> <!-- ✅ This is what actually loads theme dependencies -->
</head>
<body <?php body_class(); ?>>

<header class="profile-header">
    <div class="wp-block-site-logo">
        <a href="/login" class="custom-logo-link" rel="home">
            <img width="170" height="42" src="/wp-content/uploads/2025/01/TNE-Logo-Light.png" class="custom-logo" alt="TNE-Logo-Light.png" decoding="async" srcset="https://teamnoexcuses.local/wp-content/uploads/2025/01/TNE-Logo-Light.png 1422w, https://teamnoexcuses.local/wp-content/uploads/2025/01/TNE-Logo-Light-300x76.png 300w, https://teamnoexcuses.local/wp-content/uploads/2025/01/TNE-Logo-Light-1024x258.png 1024w, https://teamnoexcuses.local/wp-content/uploads/2025/01/TNE-Logo-Light-768x193.png 768w" sizes="(max-width: 170px) 100vw, 170px">
        </a>
    </div>
</header>
<div class="profile-page">
    <h1>Welcome, <?php echo esc_html($user_profile['name']); ?></h1>

    <?php foreach ($user_profile as $field => $value) : ?>
        <?php if (!in_array($field, ['profile_id', 'name', 'created_at', 'password'])) : ?>
            <p><strong><?php echo esc_html(ucwords(str_replace('_', ' ', $field))); ?>:</strong> <?php echo esc_html($value); ?></p>
        <?php endif; ?>
    <?php endforeach; ?>

    <p>Profile Created on: <?php echo esc_html($user_profile['created_at']); ?></p>
</div>

<a href="<?php echo wp_logout_url(home_url('/login/')); ?>">Logout</a>
<?php block_template_part('footer'); wp_footer();  ?>
