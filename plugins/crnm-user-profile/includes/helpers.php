<?php

function crnm_login_redirect($redirect_to, $request, $user) {
    if (isset($user->roles) && in_array('frontend_user', $user->roles)) {
        return home_url('/profile/' . $user->ID . '/');
    }
    return $redirect_to;
}
add_filter('login_redirect', 'crnm_login_redirect', 10, 3);

/**
 * Helper function to process workout posts and return formatted workout data
 * 
 * @param int $post_id The post ID to process
 * @return array Formatted workout data
 */
function crnm_process_workout_post($post_id, $includeExerciseId) {
    // Get ACF fields
    $acf_fields = get_fields($post_id);

    // Debug date value and convert if needed
    $date_value = get_post_meta($post_id, 'date', true);
    
    // If date is in YYYY-MM-DD format, convert to YYYYMMDD
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_value)) {
        $date_value = str_replace('-', '', $date_value);
        update_post_meta($post_id, 'date', $date_value);
    }
    
    // Expand routine information in training data
    if (isset($acf_fields['training']) && is_array($acf_fields['training'])) {
        $expanded_training = [];
        foreach ($acf_fields['training'] as $training_item) {
            $expanded_routines = [];
            
            // Skip if routine array is empty
            if (isset($training_item['routine']) && is_array($training_item['routine']) && !empty($training_item['routine'])) {
                foreach ($training_item['routine'] as $routine_item) {
                    $exercise_id = $routine_item['exercise'];
                    $exercise_post = get_post($exercise_id);
                    $exercise_title = $exercise_post ? $exercise_post->post_title : '';
                    $has_video = $exercise_post ? !!get_field('video_url', $exercise_id) : false;
                    $exercise_description = $exercise_post ? get_field('description', $exercise_id) : '';
                    
                    // Skip exercises with empty/null descriptions
                    if (empty($exercise_description) || is_null($exercise_description)) {
                        continue;
                    }
                    
                    $muscle_terms = $exercise_post ? wp_get_post_terms($exercise_id, 'muscle') : [];
                    $muscle = !empty($muscle_terms) ? $muscle_terms[0]->name : '';
                    $muscle_id = !empty($muscle_terms) ? $muscle_terms[0]->term_id : 0;
                    $routine_data = [
                        'exercise'    => $exercise_title,
                        'hasVideo'    => $has_video,
                        'description' => $exercise_description,
                        'muscle'      => $muscle,
                        'muscleId'    => $muscle_id,
                        'weight'      => $routine_item['weight'] ?? '',
                        'reps'        => $routine_item['reps'] ?? '',
                        'custom_reps' => $routine_item['custom_reps'] ?? '',
                    ];
                    if ($includeExerciseId) {
                        $routine_data['exerciseId'] = $exercise_id;
                        // Add alternative exercise IDs for workout context
                        $alt_ids = get_field('alternative_exercises', $exercise_id);
                        $alternative_ids = [];
                        if (is_array($alt_ids)) {
                            foreach ($alt_ids as $a) {
                                $id = is_object($a) ? $a->ID : $a;
                                if (get_post_status($id) === 'publish') {
                                    $alternative_ids[] = (int) $id;
                                }
                            }
                        }
                        $routine_data['alternative_ids'] = $alternative_ids;
                    }
                    $expanded_routines[] = $routine_data;
                }
            }
            
            // Only add routine to training if it has valid exercises
            if (!empty($expanded_routines)) {
                $expanded_training[] = [
                    'routine'     => $expanded_routines,
                    'sets'        => $training_item['sets'] ?? '',
                    'description' => $training_item['description'] ?? '',
                    'rest_time'   => $training_item['rest_time'] ?? '',
                ];
            }
        }
        $acf_fields['training'] = $expanded_training;
    }

    $acf_fields['id'] = $post_id;

    $muscles = [];
    if (isset($acf_fields['muscles']) && is_array($acf_fields['muscles'])) {
        foreach ($acf_fields['muscles'] as $muscle) {
            $muscles[] = array(
                'id' => $muscle->term_id,
                'name' => $muscle->name,
                'slug' => $muscle->slug,
                'priority' => intval(get_field('priority', 'muscle_' . $muscle->term_id)),
            );
        }
    }

    return [
        'date'     => $acf_fields['date'],
        'time'     => $acf_fields['time'] ?? '',
        'client'   => $acf_fields['client'],
        'completed' => $acf_fields['completed'] ?: false,
        'in_person' => $acf_fields['in_person'] ?: false,
        'muscles' => !!$acf_fields['in_person'] ? $muscles : [],
        'training' => $acf_fields['training'] ?: [],
        'id'       => $post_id,
    ];
}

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

function tne_hmac_sign($secret, $body) {
    return hash_hmac('sha256', $body, $secret);
}


// Notify the CloudFlare Worker
function tne_notify_worker($endpoint, $payload) {
    // Use JSON_UNESCAPED_SLASHES and JSON_UNESCAPED_UNICODE to match JavaScript JSON.stringify behavior
    $body = wp_json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $secret = defined('WP_WEBHOOK_HMAC_SECRET') ? WP_WEBHOOK_HMAC_SECRET : 'set_me_in_wp_config';
    $sig = tne_hmac_sign($secret, $body);

    error_log("tne_notify_worker: Sending to endpoint: " . $endpoint);
    error_log("tne_notify_worker: Signature: " . $sig);
    error_log("tne_notify_worker: Body: " . $body);

    $res = wp_remote_post($endpoint, [
        'method' => 'POST',
        'headers' => [
            'Content-Type' => 'application/json',
            'x-tne-signature' => $sig,
        ],
        'body'    => $body,
        'timeout' => 15,
        'sslverify' => true,
        'blocking' => true,
    ]);

    // Check for errors
    if (is_wp_error($res)) {
        error_log("tne_notify_worker: WP_Error - " . $res->get_error_message());
        error_log("tne_notify_worker: WP_Error code: " . $res->get_error_code());
        if ($res->get_error_data()) {
            error_log("tne_notify_worker: WP_Error data: " . print_r($res->get_error_data(), true));
        }
        return $res;
    }

    $response_code = wp_remote_retrieve_response_code($res);
    $response_body = wp_remote_retrieve_body($res);
    $response_headers = wp_remote_retrieve_headers($res);

    error_log("tne_notify_worker: Response code: " . $response_code);
    error_log("tne_notify_worker: Response body: " . $response_body);
    error_log("tne_notify_worker: Response headers: " . print_r($response_headers, true));

    if ($response_code < 200 || $response_code >= 300) {
        error_log("tne_notify_worker: Request failed with status code: " . $response_code);
    }

    return $res;
}
