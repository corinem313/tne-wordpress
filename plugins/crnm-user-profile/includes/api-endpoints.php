<?php

// Include APNs Token Authentication class
require_once plugin_dir_path(__FILE__) . 'APNsTokenAuth.php';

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

    // Endpoint for archiving a client (soft-delete to draft)
    register_rest_route('crnm/v1', '/clients/(?P<id>\d+)/archive', [
        'methods' => 'POST',
        'callback' => 'crnm_archive_client',
        'permission_callback' => function() {
            return is_user_logged_in();
        }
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

    // Endpoint for getting a single routine by ID
    register_rest_route('crnm/v1', '/routines/(?P<id>\\d+)', [
        'methods' => 'GET',
        'callback' => 'crnm_get_routine_by_id',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Endpoint for getting workouts by client
    register_rest_route('crnm/v1', '/workouts', [
        'methods' => 'GET',
        'callback' => 'crnm_get_workouts_by_client',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Lightweight endpoint for routines (fewer fields)
    register_rest_route('crnm/v2', '/routines', [
        'methods' => 'GET',
        'callback' => 'crnm_get_all_routines_v2',
        'permission_callback' => '__return_true'
    ]);

    // Endpoint for getting workouts by client
    register_rest_route('crnm/v2', '/workouts', [
        'methods' => 'GET',
        'callback' => 'crnm_get_workouts_by_client_v2',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Endpoint for getting a single workout by ID
    register_rest_route('crnm/v1', '/workouts/(?P<id>\d+)', [
        'methods' => 'GET',
        'callback' => 'crnm_get_workout_by_id',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Endpoint for getting all trainers
    register_rest_route('crnm/v1', '/trainers', [
        'methods' => 'GET',
        'callback' => 'crnm_get_all_trainers',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Endpoint for getting schedules for a single day
    register_rest_route('crnm/v1', '/schedules', [
        'methods' => 'POST',
        'callback' => 'crnm_get_all_schedules_single_day',
        'permission_callback' => '__return_true'
    ]);

    // Endpoint for getting schedules for a week range (calendar view)
    register_rest_route('crnm/v1', '/schedules/week', [
        'methods' => 'POST',
        'callback' => 'crnm_get_weekly_schedules',
        'permission_callback' => '__return_true'
    ]);

    // Register device token endpoint
    register_rest_route('crnm/v1', '/device-token', [
        'methods' => 'POST',
        'callback' => 'register_device_token',
        'permission_callback' => '__return_true' // Allow all access for testing
    ]);

    // Send notification endpoint
    register_rest_route('crnm/v1', '/send-notification', [
        'methods' => 'POST',
        'callback' => 'send_push_notification',
        'permission_callback' => '__return_true'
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

function crnm_archive_client($request) {
    $client_id = intval($request['id']);

    if (!$client_id) {
        return new WP_Error('invalid_id', 'Client ID is required', ['status' => 400]);
    }

    $post = get_post($client_id);
    if (!$post || $post->post_type !== 'crnm_user_profile') {
        return new WP_Error('not_found', 'Client not found', ['status' => 404]);
    }

    $current_user_id = get_current_user_id();
    $assigned_trainer_post_id = intval(get_field('trainer', $client_id));
    $assigned_trainer_wp_user_id = intval(get_field('wp_user_id', $assigned_trainer_post_id));
    $is_admin = current_user_can('administrator');

    // Fallback if wp_user_id is missing on the trainer profile.
    if (!$assigned_trainer_wp_user_id && $assigned_trainer_post_id) {
        $trainer_email = get_field('email', $assigned_trainer_post_id);
        if ($trainer_email) {
            $trainer_user = get_user_by('email', $trainer_email);
            $assigned_trainer_wp_user_id = $trainer_user ? intval($trainer_user->ID) : 0;
        }
    }

    if (!$is_admin && $current_user_id !== $assigned_trainer_wp_user_id) {
        return new WP_Error(
            'forbidden',
            'You are not authorized to archive this client',
            ['status' => 403]
        );
    }

    if ($post->post_status === 'draft') {
        return [
            'success' => true,
            'id' => $client_id,
            'status' => 'draft',
            'already_archived' => true,
        ];
    }

    $result = wp_update_post([
        'ID' => $client_id,
        'post_status' => 'draft',
    ], true);

    if (is_wp_error($result)) {
        return new WP_Error(
            'update_failed',
            'Failed to archive client: ' . $result->get_error_message(),
            ['status' => 500]
        );
    }

    return [
        'success' => true,
        'id' => $client_id,
        'status' => 'draft',
        'already_archived' => false,
    ];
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
            if (isset($acf_fields['video'])) {
                $filtered_acf['video_url'] = $acf_fields['video'];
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

            // Get alternative exercise IDs
            $alt_ids = get_field('alternative_exercises', $post_id);
            $alternative_ids = [];
            if (is_array($alt_ids)) {
                foreach ($alt_ids as $a) {
                    $id = is_object($a) ? $a->ID : $a;
                    if (get_post_status($id) === 'publish') {
                        $alternative_ids[] = (int) $id;
                    }
                }
            }
            
            // Create routine array with specific fields
            $routines[] = [
                'id' => $post_id,
                'date' => get_the_date(),
                'slug' => get_post_field('post_name'),
                'type' => get_post_type(),
                'title' => get_the_title(),
                'spanish' => $acf_fields['spanish'] ?: '',
                'equipment' => $acf_fields['equipment'] ?: '',
                'muscle' => $muscle ? [
                    'id' => $muscle->term_id,
                    'name' => $muscle->name,
                    'slug' => $muscle->slug,
                    'priority' => intval(get_field('priority', 'muscle_' . $muscle->term_id)),
                ] : null,
                'acf' => $filtered_acf,
                'alternative_ids' => $alternative_ids,
            ];
        }
    }

    wp_reset_postdata();
    return $routines;
}

function crnm_get_all_routines_v2() {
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

            $spanish = get_field('spanish', $post_id) ?: '';

            $muscle_terms = wp_get_post_terms($post_id, 'muscle');
            $muscle = !empty($muscle_terms) ? $muscle_terms[0] : null;

            $routines[] = [
                'id' => $post_id,
                'title' => get_the_title(),
                'spanish' => $spanish,
                'muscle' => $muscle ? $muscle->name : null,
                'muscle_id' => $muscle ? $muscle->term_id : null,
            ];
        }
    }

    wp_reset_postdata();
    return $routines;
}

function crnm_get_routine_by_id($request) {
    $post_id = isset($request['id']) ? intval($request['id']) : 0;

    if (!$post_id) {
        return new WP_Error('missing_id', 'Routine ID is required', ['status' => 400]);
    }

    $post = get_post($post_id);

    if (!$post || $post->post_type !== 'routine' || $post->post_status !== 'publish') {
        return new WP_Error('not_found', 'Routine not found', ['status' => 404]);
    }

    // Get ACF fields
    $acf_fields = get_fields($post_id);

    // Filter ACF fields to only include specific fields
    $filtered_acf = [];

    if (isset($acf_fields['description'])) {
        $filtered_acf['description'] = $acf_fields['description'];
    }

    if (isset($acf_fields['image']) && is_array($acf_fields['image']) && isset($acf_fields['image']['url'])) {
        $filtered_acf['image'] = $acf_fields['image']['url'];
    } elseif (isset($acf_fields['image']) && is_string($acf_fields['image'])) {
        $filtered_acf['image'] = $acf_fields['image'];
    }

    if (isset($acf_fields['video'])) {
        $filtered_acf['video_url'] = $acf_fields['video'];
    }

    if (isset($acf_fields['alt_image']) && is_array($acf_fields['alt_image']) && isset($acf_fields['alt_image']['url'])) {
        $filtered_acf['alt_image'] = $acf_fields['alt_image']['url'];
    } elseif (isset($acf_fields['alt_image']) && is_string($acf_fields['alt_image'])) {
        $filtered_acf['alt_image'] = $acf_fields['alt_image'];
    }

    if (isset($acf_fields['alt_video_url'])) {
        $filtered_acf['alt_video_url'] = $acf_fields['alt_video_url'];
    }

    // Get muscle term
    $muscle_terms = wp_get_post_terms($post_id, 'muscle');
    $muscle = !empty($muscle_terms) ? $muscle_terms[0] : null;

    $routine = [
        'id' => $post_id,
        'date' => get_the_date('', $post_id),
        'slug' => get_post_field('post_name', $post_id),
        'type' => get_post_type($post_id),
        'title' => get_the_title($post_id),
        'spanish' => $acf_fields['spanish'] ?: '',
        'equipment' => $acf_fields['equipment'] ?: '',
        'muscle' => $muscle ? [
            'id' => $muscle->term_id,
            'name' => $muscle->name,
            'slug' => $muscle->slug,
            'priority' => intval(get_field('priority', 'muscle_' . $muscle->term_id)),
        ] : null,
        'acf' => $filtered_acf
    ];

    // Add alternative exercises
    $alternative_ids = get_field('alternative_exercises', $post_id);
    $alternatives = [];

    if (is_array($alternative_ids)) {
        foreach ($alternative_ids as $alt_post) {
            $alt_id = is_object($alt_post) ? $alt_post->ID : $alt_post;
            $alt_post_obj = get_post($alt_id);
            if ($alt_post_obj && $alt_post_obj->post_type === 'routine' && $alt_post_obj->post_status === 'publish') {
                $alt_acf = get_fields($alt_id);
                $alt_muscle_terms = wp_get_post_terms($alt_id, 'muscle');
                $alt_muscle = !empty($alt_muscle_terms) ? $alt_muscle_terms[0] : null;
                $alt_image = is_array($alt_acf['image'] ?? null) && isset($alt_acf['image']['url']) ? $alt_acf['image']['url'] : ($alt_acf['image'] ?? '');
                $alt_video = $alt_acf['video'] ?? $alt_acf['video_url'] ?? '';
                $alternatives[] = [
                    'id' => $alt_id,
                    'title' => get_the_title($alt_id),
                    'spanish' => $alt_acf['spanish'] ?? '',
                    'equipment' => $alt_acf['equipment'] ?? '',
                    'muscle' => $alt_muscle ? ['id' => $alt_muscle->term_id, 'name' => $alt_muscle->name, 'slug' => $alt_muscle->slug] : null,
                    'acf' => [
                        'description' => $alt_acf['description'] ?? '',
                        'image' => $alt_image,
                        'video_url' => $alt_video,
                        'alt_video_url' => $alt_acf['alt_video_url'] ?? '',
                    ],
                ];
            }
        }
    }
    $routine['alternatives'] = $alternatives;

    return $routine;
}

function crnm_get_workouts_by_client_v2($request) {
    // Get client_id from query parameters
    $client_id = $request->get_param('client_id');
    $trainer_id = $request->get_param('trainer_id');
    $includeExerciseId = $request->get_param('includeExerciseId');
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
        'post_status' => ['publish', 'future'],
        'meta_query' => [
            [
                'key' => 'client',
                'value' => $client_id,
                'compare' => '='
            ]
        ],
        'orderby' => 'date',
        'order' => 'DESC'
    ];

    $query = new WP_Query($args);
    $workouts = [];
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $workouts[] = crnm_process_workout_post($post_id, $includeExerciseId);
        }
    }

    wp_reset_postdata();
    return $workouts;
}

function crnm_get_workouts_by_client($request) {
    // Get client_id from query parameters
    $client_id = $request->get_param('client_id');
    $includeExerciseId = $request->get_param('includeExerciseId');
    $latest = $request->get_param('latest') === 'true';
    
    if (!$client_id) {
        return new WP_Error('missing_client_id', 'Client ID is required', ['status' => 400]);
    }

    $args = [
        'post_type' => 'workout',
        'posts_per_page' => $latest ? 7 : -1,
        'post_status' => ['publish', 'future'],
        'meta_query' => [
            [
                'key' => 'client',
                'value' => $client_id,
                'compare' => '='
            ]
        ],
        'orderby' => 'date',
        'order' => 'DESC'
    ];

    $query = new WP_Query($args);
    $workouts = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $workouts[] = crnm_process_workout_post($post_id, $includeExerciseId);
        }
    }

    wp_reset_postdata();
    return $workouts;
}

function crnm_get_workout_by_id($request) {
    $post_id = isset($request['id']) ? intval($request['id']) : 0;
    $includeExerciseId = true;

    if (!$post_id) {
        return new WP_Error('missing_id', 'Workout ID is required', ['status' => 400]);
    }

    $post = get_post($post_id);

    // Allow both 'publish' and 'future' status (like other workout endpoints)
    if (!$post || $post->post_type !== 'workout' || !in_array($post->post_status, ['publish', 'future'])) {
        return new WP_Error('not_found', 'Workout not found', ['status' => 404]);
    }

    $workout = crnm_process_workout_post($post_id, $includeExerciseId);

    wp_reset_postdata();
    return $workout;
}

function crnm_get_all_schedules_single_day($request) {
    $params = $request->get_params();
    $trainer_id = $params['trainer_id'];
    $date = $params['date'];
    $includeExerciseId = $params['includeExerciseId'] ?? false;

    if (!$trainer_id) {
        return new WP_Error('missing_trainer_id', 'Trainer ID is required', ['status' => 400]);
    }
    
    if (!$date) {
        return new WP_Error('missing_date', 'Date is required', ['status' => 400]);
    }

    $args = [
        'post_type' => 'workout',
        'author' => $trainer_id,
        'posts_per_page' => -1,
        'post_status' => ['publish', 'future'],
        'date_query' => [
            [
                'year' => date('Y', strtotime($date)),
                'month' => date('n', strtotime($date)),
                'day' => date('j', strtotime($date))
            ]
        ],
        'orderby' => 'date',
        'order' => 'DESC'
    ];

    $query = new WP_Query($args);
    $workouts = [];
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $date = get_field('date', $post_id);
            $time = get_field('time', $post_id);
            $client_id = get_field('client', $post_id);
            $client_name = $client_id ? get_the_title($client_id) : '';

            $workouts[] = [
                'date' => $date,
                'time' => $time ?? '',
                'client' => $client_name
            ];
        }
    }

    wp_reset_postdata();
    return $workouts;
}

function crnm_get_weekly_schedules($request) {
    $params = $request->get_params();
    $trainer_id = $params['trainer_id'] ?? null;
    $start_date = $params['start_date'] ?? null;
    $end_date = $params['end_date'] ?? null;

    if (!$trainer_id) {
        return new WP_Error('missing_trainer_id', 'Trainer ID is required', ['status' => 400]);
    }
    if (!$start_date || !$end_date) {
        return new WP_Error('missing_dates', 'start_date and end_date are required', ['status' => 400]);
    }

    // ACF stores date fields as yyyyMMdd in wp_postmeta
    $acf_start = str_replace('-', '', $start_date);
    $acf_end = str_replace('-', '', $end_date);

    $args = [
        'post_type' => 'workout',
        'author' => $trainer_id,
        'posts_per_page' => -1,
        'post_status' => ['publish', 'future'],
        'meta_query' => [
            [
                'key' => 'date',
                'value' => [$acf_start, $acf_end],
                'compare' => 'BETWEEN',
                'type' => 'DATE'
            ]
        ],
        'orderby' => 'meta_value',
        'meta_key' => 'date',
        'order' => 'ASC'
    ];

    $query = new WP_Query($args);
    $schedules = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $date = get_field('date', $post_id);
            $time = get_field('time', $post_id);
            $client_id = get_field('client', $post_id);
            $client_name = $client_id ? get_the_title($client_id) : '';
            $in_person = get_field('in_person', $post_id);
            $completed = get_field('completed', $post_id);

            $schedules[] = [
                'date' => $date,
                'time' => $time ?? '',
                'client' => $client_name,
                'client_id' => intval($client_id),
                'workout_id' => $post_id,
                'in_person' => (bool) $in_person,
                'completed' => (bool) $completed,
            ];
        }
    }

    wp_reset_postdata();
    return $schedules;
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
    
    // If user is a client, get trainer information
    if ($user->roles[0] !== 'trainer') {
        $acf_fields = get_fields($user_post_id);
        $trainer_info = null;
        
        if (isset($acf_fields['trainer']) && !empty($acf_fields['trainer'])) {
            $trainer_post_id = $acf_fields['trainer'];
            $trainer = get_post($trainer_post_id);
            if ($trainer) {
                // Get the WordPress user ID for the trainer
                $trainer_wp_user_id = get_field('wp_user_id', $trainer_post_id);
                if (!$trainer_wp_user_id) {
                    // Fallback: try to find WordPress user by email
                    $trainer_email = get_field('email', $trainer_post_id);
                    if ($trainer_email) {
                        $trainer_user = get_user_by('email', $trainer_email);
                        $trainer_wp_user_id = $trainer_user ? $trainer_user->ID : null;
                    }
                }
                
                $trainer_info = [
                    'id' => $trainer_post_id,
                    'wp_user_id' => $trainer_wp_user_id,
                    'name' => $trainer->post_title,
                    'email' => get_field('email', $trainer_post_id)
                ];
            }
        }
        
        $user_data['trainer'] = $trainer_info;
    }
    
    return array(
        'success' => true,
        'user' => $user_data,
        'message' => 'Login successful',
    );
}


/**
 * Register device token
 * 
 * @param WP_REST_Request $request The request object
 * @return WP_REST_Response|WP_Error The response object
 */
function register_device_token($request) {
    $params = $request->get_params();
    
    // Validate required parameters
    if (empty($params['user_id'])) {
        return new WP_Error('missing_user_id', 'User ID is required', array('status' => 400));
    }
    
    if (empty($params['wp_user_id'])) {
        return new WP_Error('missing_wp_user_id', 'WordPress User ID is required', array('status' => 400));
    }
    
    if (empty($params['device_token'])) {
        return new WP_Error('missing_device_token', 'Device token is required', array('status' => 400));
    }
    
    if (empty($params['user_role'])) {
        return new WP_Error('missing_user_role', 'User role is required', array('status' => 400));
    }
    
    $user_id = sanitize_text_field($params['user_id']);
    $wp_user_id = sanitize_text_field($params['wp_user_id']);
    $device_token = sanitize_text_field($params['device_token']);
    $user_role = sanitize_text_field($params['user_role']);
    
    // Validate that the WordPress user exists
    $user = get_user_by('ID', $wp_user_id);
    if (!$user) {
        return new WP_Error('invalid_wp_user_id', 'WordPress user not found', array('status' => 404));
    }
    
    // Validate user role
    $valid_roles = array('trainer', 'frontend_user');
    if ($user_role === 'client') {
        $user_role = 'frontend_user';
    }
    if (!in_array($user_role, $valid_roles)) {
        return new WP_Error('invalid_user_role', 'Invalid user role. Must be either "trainer" or "client"', array('status' => 400));
    }
    
    // Validate device token format (basic validation for APNs tokens)
    if (strlen($device_token) < 64 || strlen($device_token) > 200) {
        return new WP_Error('invalid_device_token', 'Device token appears to be invalid (incorrect length)', array('status' => 400));
    }
    
    // Check if values already exist and are identical
    $existing_token = get_user_meta($wp_user_id, 'device_token', true);
    $existing_role = get_user_meta($wp_user_id, 'user_role', true);
    
    // If values are already identical, return success immediately
    if ($existing_token === $device_token && $existing_role === $user_role) {
        return array(
            'success' => true,
            'message' => 'Device token already registered with identical values',
            'data' => array(
                'user_id' => $user_id,
                'wp_user_id' => $wp_user_id,
                'user_role' => $user_role,
                'token_length' => strlen($device_token),
                'status' => 'unchanged'
            )
        );
    }
    
    // Store device token in database
    $token_result = update_user_meta($wp_user_id, 'device_token', $device_token);
    $role_result = update_user_meta($wp_user_id, 'user_role', $user_role);
    
    // Debug logging
    error_log("Device token registration debug - WP User ID: $wp_user_id, Token result: " . var_export($token_result, true) . ", Role result: " . var_export($role_result, true));
    
    // Verify the values were actually stored
    $stored_token = get_user_meta($wp_user_id, 'device_token', true);
    $stored_role = get_user_meta($wp_user_id, 'user_role', true);
    
    if ($stored_token !== $device_token) {
        return new WP_Error('token_storage_failed', 'Failed to store device token in database', array('status' => 500));
    }
    
    if ($stored_role !== $user_role) {
        return new WP_Error('role_storage_failed', 'Failed to store user role in database', array('status' => 500));
    }
    
    return array(
        'success' => true,
        'message' => 'Device token registered successfully',
        'data' => array(
            'user_id' => $user_id,
            'wp_user_id' => $wp_user_id,
            'user_role' => $user_role,
            'token_length' => strlen($device_token)
        )
    );
}

/**
 * Send push notification
 * 
 * @param WP_REST_Request $request The request object
 * @return WP_REST_Response|WP_Error The response object
 */
function send_push_notification($request) {
    $params = $request->get_params();
    
    $user_id = sanitize_text_field($params['user_id']);
    $notification_type = sanitize_text_field($params['notification_type']);
    $title = sanitize_text_field($params['title']);
    $body = sanitize_text_field($params['body']);
    $data = $params['data'];
    
    // Get device token from database
    $device_token = get_user_meta($user_id, 'device_token', true);
    
    if (!$device_token) {
        return new WP_Error('no_device_token', 'No device token found for user', array('status' => 404));
    }
    
    // Send APNs notification
    $result = send_apns_notification($device_token, $title, $body, $data);
    
    if ($result) {
        return array(
            'success' => true,
            'message' => 'Notification sent successfully'
        );
    } else {
        return new WP_Error('notification_failed', 'Failed to send notification', array('status' => 500));
    }
}

/**
 * Send APNs notification using token-based authentication
 * 
 * @param string $device_token The device token
 * @param string $title The title of the notification
 * @param string $body The body of the notification
 * @param array $data The data to send with the notification
 * @return bool True if the notification was sent successfully, false otherwise
 */
function send_apns_notification($device_token, $title, $body, $data) {
    // Initialize APNs Token Authentication
    $apns = new APNsTokenAuth(
        'WMV9KNRBTW',           // Replace with your 10-character key ID
        'MQMU5969LW',          // Replace with your team ID
        'com.corinem.PersonalTrainerManager', // Your bundle ID
        plugin_dir_path(__FILE__) . '../assets/apns-credentials/AuthKey_WMV9KNRBTW.p8'  // Path to your .p8 file
    );
    
    // Send notification using the APNsTokenAuth class
    return $apns->sendNotification($device_token, $title, $body, $data);
}