<?php

function crnm_add_profile_rewrite_rule() {
    add_rewrite_rule('^profile/([0-9]+)/?', 'index.php?user_profile=$matches[1]', 'top');
}
add_action('init', 'crnm_add_profile_rewrite_rule');

function crnm_add_profile_query_var($vars) {
    $vars[] = 'user_profile';
    return $vars;
}
add_filter('query_vars', 'crnm_add_profile_query_var');

function crnm_load_profile_template($template) {
    if (get_query_var('user_profile')) {
        return CRNM_UP_PATH . 'templates/profile-template.php';
    }
    return $template;
}
add_filter('template_include', 'crnm_load_profile_template');
