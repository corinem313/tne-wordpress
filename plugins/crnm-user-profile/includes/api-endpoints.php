<?php

add_action('rest_api_init', 'crnm_register_api_endpoints');

function crnm_register_api_endpoints() {
    // Endpoint for user login
    register_rest_route('crnm/v1', '/wp-login', array(
        'methods' => 'POST',
        'callback' => 'wp_rest_login',
        'permission_callback' => '__return_true',
        'args' => array(
            'username' => array(
                'required' => true,
                'type' => 'string',
            ),
            'password' => array(
                'required' => true,
                'type' => 'string',
            ),
        ),
    ));

    // Endpoint for getting user profile
    register_rest_route('crnm/v1', '/profile/(?P<id>\d+)', [
        'methods' => 'GET',
        'callback' => 'crnm_get_user_profile',
        'permission_callback' => function() {
            return current_user_can('read');
        }
    ]);

    // New endpoint for getting all clients / or by trainer
    register_rest_route('crnm/v1', '/clients', [
        'methods' => 'GET',
        'callback' => 'crnm_get_all_clients',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Endpoint for getting all muscles
    register_rest_route('crnm/v1', '/muscles', [
        'methods' => 'GET',
        'callback' => 'crnm_get_all_muscles',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Endpoint for getting all routines
    register_rest_route('crnm/v1', '/routines', [
        'methods' => 'GET',
        'callback' => 'crnm_get_all_routines',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Endpoint for getting workouts by client
    register_rest_route('crnm/v1', '/workouts', [
        'methods' => 'GET',
        'callback' => 'crnm_get_workouts_by_client',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Endpoint for getting workouts by client
    register_rest_route('crnm/v2', '/workouts', [
        'methods' => 'GET',
        'callback' => 'crnm_get_workouts_by_client_v2',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Endpoint for getting all trainers
    register_rest_route('crnm/v1', '/trainers', [
        'methods' => 'GET',
        'callback' => 'crnm_get_all_trainers',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);
}

function crnm_get_user_profile($request) {
    $user_id = $request['id'];
    if (get_current_user_id() != $user_id && !current_user_can('administrator')) {
        return new WP_Error('unauthorized', 'Unauthorized access', ['status' => 403]);
    }

    return [
        'ID' => $user_id,
        'email' => get_post_meta($user_id, 'email', true),
        'name' => get_the_title($user_id),
    ];
}

function crnm_get_all_clients($request) {
    $trainer_id = $request->get_param('trainer_id');

    $args = [
        'post_type' => 'crnm_user_profile',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC'
    ];

    if ($trainer_id) {
        $args['meta_query'] = [
            [
                'key'     => 'trainer',
                'value'   => $trainer_id,
                'compare' => '='
            ]
        ];        
    }

    $query = new WP_Query($args);
    $clients = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            
            // Get ACF fields
            $acf_fields = get_fields($post_id);
            
            // Remove password field from ACF fields
            if (isset($acf_fields['password'])) {
                unset($acf_fields['password']);
            }

            // Get trainer information if assigned
            $trainer_info = null;
            if (isset($acf_fields['trainer']) && !empty($acf_fields['trainer'])) {
                $trainer_id = $acf_fields['trainer'];
                $trainer = get_post($trainer_id);
                if ($trainer) {
                    $trainer_info = [
                        'id' => $trainer_id,
                        'name' => $trainer->post_title,
                        'email' => get_field('email', $trainer_id)
                    ];
                }
            }
            
            // Create client array with specific fields
            $clients[] = [
                'id' => $post_id,
                'title' => get_the_title(),
                'date' => get_the_date(),
                'type' => get_post_type(),
                'acf' => $acf_fields,
                'trainer' => $trainer_info
            ];
        }
    }

    wp_reset_postdata();
    return $clients;
}

function crnm_get_all_muscles() {
    $args = [
        'taxonomy' => 'muscle',
        'hide_empty' => false,
        'orderby' => 'meta_value_num',
        'meta_key' => 'priority',
        'order' => 'ASC',
    ];

    $terms = get_terms($args);
    $muscles = [];

    if (!is_wp_error($terms)) {
        foreach ($terms as $term) {
            // Get ACF fields
            $acf_fields = get_fields($term);
            
            // Create muscle array with specific fields
            $muscles[] = [
                'id' => $term->term_id,
                'name' => $term->name,
                'slug' => $term->slug,
                'priority' => intval($acf_fields['priority'] ?: 100),
            ];
        }
    }

    // Sort muscles array by priority
    usort($muscles, function($a, $b) {
        return $a['priority'] - $b['priority'];
    });

    return $muscles;
}

function crnm_get_all_routines() {
    $args = [
        'post_type' => 'routine',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC'
    ];

    $query = new WP_Query($args);
    $routines = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            
            // Get ACF fields
            $acf_fields = get_fields($post_id);
            
            // Filter ACF fields to only include specific fields
            $filtered_acf = [];
            
            // Add description if it exists
            if (isset($acf_fields['description'])) {
                $filtered_acf['description'] = $acf_fields['description'];
            }
            
            // Add image URL if it exists
            if (isset($acf_fields['image']) && is_array($acf_fields['image']) && isset($acf_fields['image']['url'])) {
                $filtered_acf['image'] = $acf_fields['image']['url'];
            } elseif (isset($acf_fields['image']) && is_string($acf_fields['image'])) {
                $filtered_acf['image'] = $acf_fields['image'];
            }
            
            // Add video URL if it exists
            if (isset($acf_fields['video_url'])) {
                $filtered_acf['video_url'] = $acf_fields['video_url'];
            }
            
            // Add alt_image URL if it exists
            if (isset($acf_fields['alt_image']) && is_array($acf_fields['alt_image']) && isset($acf_fields['alt_image']['url'])) {
                $filtered_acf['alt_image'] = $acf_fields['alt_image']['url'];
            } elseif (isset($acf_fields['alt_image']) && is_string($acf_fields['alt_image'])) {
                $filtered_acf['alt_image'] = $acf_fields['alt_image'];
            }
            
            // Add alt_video_url if it exists
            if (isset($acf_fields['alt_video_url'])) {
                $filtered_acf['alt_video_url'] = $acf_fields['alt_video_url'];
            }
            
            // Get muscle term
            $muscle_terms = wp_get_post_terms($post_id, 'muscle');
            $muscle = !empty($muscle_terms) ? $muscle_terms[0] : null;
            
            // Create routine array with specific fields
            $routines[] = [
                'id' => $post_id,
                'date' => get_the_date(),
                'slug' => get_post_field('post_name'),
                'type' => get_post_type(),
                'title' => get_the_title(),
                'muscle' => $muscle ? [
                    'id' => $muscle->term_id,
                    'name' => $muscle->name,
                    'slug' => $muscle->slug,
                    'priority' => intval(get_field('priority', 'muscle_' . $muscle->term_id)),
                ] : null,
                'acf' => $filtered_acf
            ];
        }
    }

    wp_reset_postdata();
    return $routines;
}

function crnm_get_workouts_by_client_v2($request) {
    // Get client_id from query parameters
    $client_id = $request->get_param('client_id');
    $trainer_id = $request->get_param('trainer_id');
    $latest = $request->get_param('latest') === 'true';
    
    if (!$client_id) {
        return new WP_Error('missing_client_id', 'Client ID is required', ['status' => 400]);
    }
    
    if (!$trainer_id) {
        return new WP_Error('missing_trainer_id', 'Trainer ID is required', ['status' => 400]);
    }

    $args = [
        'post_type' => 'workout',
        'author' => $trainer_id,
        'posts_per_page' => $latest ? 7 : -1,
        'post_status' => 'publish',
        'meta_query' => [
            [
                'key' => 'client',
                'value' => $client_id,
                'compare' => '='
            ]
        ],
        'orderby' => 'meta_value_num',
        'meta_key' => 'date',
        'order' => 'DESC'
    ];

    $query = new WP_Query($args);
    $workouts = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            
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
                    if (isset($training_item['routine']) && is_array($training_item['routine'])) {
                        foreach ($training_item['routine'] as $routine_item) {
                            $exercise_id = $routine_item['exercise'];
                            $exercise_post = get_post($exercise_id);
                            $exercise_title = $exercise_post ? $exercise_post->post_title : '';
                            $exercise_description = $exercise_post ? get_field('description', $exercise_id) : '';
                            $muscle_terms = $exercise_post ? wp_get_post_terms($exercise_id, 'muscle') : [];
                            $muscle = !empty($muscle_terms) ? $muscle_terms[0]->name : '';
                            $muscle_id = !empty($muscle_terms) ? $muscle_terms[0]->term_id : 0;
                            $expanded_routines[] = [
                                'exercise'    => $exercise_title,
                                'description' => $exercise_description,
                                'muscle'      => $muscle,
                                'muscleId'    => $muscle_id,
                                'weight'      => $routine_item['weight'] ?? '',
                                'reps'        => $routine_item['reps'] ?? '',
                                'custom_reps' => $routine_item['custom_reps'] ?? '',
                            ];
                        }
                    }
                    $expanded_training[] = [
                        'routine'     => $expanded_routines,
                        'sets'        => $training_item['sets'] ?? '',
                        'description' => $training_item['description'] ?? '',
                        'rest_time'   => $training_item['rest_time'] ?? '',
                    ];
                }
                $acf_fields['training'] = $expanded_training;
            }

            $acf_fields['id'] = $post_id;
            // Build response object with expanded training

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

            $workout_item = [
                'date'     => $acf_fields['date'],
                'client'   => $acf_fields['client'],
                'completed' => $acf_fields['completed'] ?: false,
                'in_person' => $acf_fields['in_person'] ?: false,
                'muscles' => !!$acf_fields['in_person'] ? $muscles : [],
                'training' => $acf_fields['training'] ?: [],
                'id'       => $post_id,
            ];
            $workouts[] = $workout_item;
        }
    }

    wp_reset_postdata();
    return $workouts;
}

function crnm_get_workouts_by_client($request) {
    // Get client_id from query parameters
    $client_id = $request->get_param('client_id');
    $latest = $request->get_param('latest') === 'true';
    
    if (!$client_id) {
        return new WP_Error('missing_client_id', 'Client ID is required', ['status' => 400]);
    }

    $args = [
        'post_type' => 'workout',
        'posts_per_page' => $latest ? 7 : -1,
        'post_status' => 'publish',
        'meta_query' => [
            [
                'key' => 'client',
                'value' => $client_id,
                'compare' => '='
            ]
        ],
        'orderby' => 'meta_value_num',
        'meta_key' => 'date',
        'order' => 'DESC'
    ];

    $query = new WP_Query($args);
    $workouts = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            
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
                    if (isset($training_item['routine']) && is_array($training_item['routine'])) {
                        foreach ($training_item['routine'] as $routine_item) {
                            $exercise_id = $routine_item['exercise'];
                            $exercise_post = get_post($exercise_id);
                            $exercise_title = $exercise_post ? $exercise_post->post_title : '';
                            $exercise_description = $exercise_post ? get_field('description', $exercise_id) : '';
                            $muscle_terms = $exercise_post ? wp_get_post_terms($exercise_id, 'muscle') : [];
                            $muscle = !empty($muscle_terms) ? $muscle_terms[0]->name : '';
                            $muscle_id = !empty($muscle_terms) ? $muscle_terms[0]->term_id : 0;
                            $expanded_routines[] = [
                                'exercise'    => $exercise_title,
                                'description' => $exercise_description,
                                'muscle'      => $muscle,
                                'muscleId'    => $muscle_id,
                                'weight'      => $routine_item['weight'] ?? '',
                                'reps'        => $routine_item['reps'] ?? '',
                                'custom_reps' => $routine_item['custom_reps'] ?? '',
                            ];
                        }
                    }
                    $expanded_training[] = [
                        'routine'     => $expanded_routines,
                        'sets'        => $training_item['sets'] ?? '',
                        'description' => $training_item['description'] ?? '',
                        'rest_time'   => $training_item['rest_time'] ?? '',
                    ];
                }
                $acf_fields['training'] = $expanded_training;
            }

            $acf_fields['id'] = $post_id;
            // Build response object with expanded training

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

            $workout_item = [
                'date'     => $acf_fields['date'],
                'client'   => $acf_fields['client'],
                'completed' => $acf_fields['completed'] ?: false,
                'in_person' => $acf_fields['in_person'] ?: false,
                'muscles' => !!$acf_fields['in_person'] ? $muscles : [],
                'training' => $acf_fields['training'] ?: [],
                'id'       => $post_id,
            ];
            $workouts[] = $workout_item;
        }
    }

    wp_reset_postdata();
    return $workouts;
}

function crnm_get_all_trainers() {
    $args = [
        'post_type' => 'crnm_trainer',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC'
    ];

    $query = new WP_Query($args);
    $trainers = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            
            // Get ACF fields
            $acf_fields = get_fields($post_id);
            
            // Remove password field from ACF fields
            if (isset($acf_fields['password'])) {
                unset($acf_fields['password']);
            }
            
            // Create trainer array with specific fields
            $trainers[] = [
                'id' => $post_id,
                'title' => get_the_title(),
                'date' => get_the_date(),
                'type' => get_post_type(),
                'acf' => $acf_fields
            ];
        }
    }

    wp_reset_postdata();
    return $trainers;
}

/**
 * Login using WordPress's wp_signon function
 * 
 * @param WP_REST_Request $request The request object
 * @return WP_REST_Response|WP_Error The response object
 */
function wp_rest_login($request) {
    $username = $request->get_param('username');
    $password = $request->get_param('password');
    // Create credentials array
    $credentials = array(
        'user_login' => $username,
        'user_password' => $password,
    );
    
    // Attempt to sign on
    $user = wp_signon($credentials);
    
    if (is_wp_error($user)) {
        return new WP_Error(
            'wp_login_failed',
            $user->get_error_message(),
            array('status' => 403)
        );
    }

    $post_type = $user->roles[0] === 'trainer' ? 'crnm_trainer' : 'crnm_user_profile';
    // Get all trainer posts by email
    $args = array(
        'post_type' => $post_type,
        'posts_per_page' => 1,
        'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => 'email',
                'value' => $user->user_email,
                'compare' => '='
            )
        )
    );
    

    $user_query = new WP_Query($args);
    $trainer_post_id = null;

    if ($user_query->have_posts()) {
        $user_query->the_post();
        $user_post_id = get_the_ID();
    }
    wp_reset_postdata();

    if ($user_post_id == null) {
        return array(
            'success' => false,
            'user' => null,
            'message' => 'Login Failed',
        );
    }
    
    // Get user data
    $user_data = array(
        'id' => $user_post_id,
        'wp_user_id' => $user->ID,
        'email' => $user->user_email,
        'first_name' => $user->first_name,
        'last_name' => $user->last_name,
        'roles' => $user->roles[0] === 'trainer' ? ['trainer'] : ['client']
    );
    
    return array(
        'success' => true,
        'user' => $user_data,
        'message' => 'Login successful',
    );
}