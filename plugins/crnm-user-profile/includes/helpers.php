<?php

function crnm_login_redirect($redirect_to, $request, $user) {
    if (isset($user->roles) && in_array('frontend_user', $user->roles)) {
        return home_url('/profile/' . $user->ID . '/');
    }
    return $redirect_to;
}
add_filter('login_redirect', 'crnm_login_redirect', 10, 3);

function crnm_get_full_user_profile($user_id) {
    $query = new WP_Query([
        'post_type'      => 'crnm_user_profile', // Query the User Profile CPT
        'posts_per_page' => 1,
        'meta_query'     => [
            [
                'key'     => 'client_user_id', // Match the stored WordPress user ID
                'value'   => $user_id,
                'compare' => '='
            ]
        ]
    ]);

    if ($query->have_posts()) {
        $query->the_post();
        $profile_data = get_fields(); // Fetch all ACF fields dynamically
        $profile_data['profile_id'] = get_the_ID();
        $profile_data['name'] = get_the_title();
        $profile_data['created_at'] = get_the_date();
        wp_reset_postdata(); // Always reset post data after WP_Query
        return $profile_data;
    }

    return null;
}
