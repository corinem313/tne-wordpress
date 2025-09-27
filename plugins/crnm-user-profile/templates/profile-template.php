<?php
$user_id = get_query_var('user_profile');

// if (!is_user_logged_in() || (get_current_user_id() != $user_id && current_user_can('administrator'))) {
//     wp_redirect(home_url());
//     exit;
// }

require_once CRNM_UP_PATH . 'includes/helpers.php';
$user_profile = crnm_get_full_user_profile($user_id);

// if (!$user_profile) {
//     wp_redirect(home_url());
//     exit;
// }

add_filter('show_admin_bar', '__return_false');

// Load theme assets (CSS and JavaScript) without header/footer HTML
wp_enqueue_scripts();
do_action('wp_enqueue_scripts');

// Load custom FSE header template part
$custom_header = get_block_template(get_stylesheet() . '//client-profile-header', 'wp_template_part');
if ($custom_header && !empty($custom_header->content)) {
    echo do_blocks($custom_header->content);
}
wp_print_styles();
wp_print_head_scripts();

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


<div class="user-profile">
        <div class="user-profile__app">
            <!-- Header -->

            <main class="user-profile__main-content">
                <!-- Client Info Card -->
                <div class="user-profile__card user-profile__client-info-card">
                    <div class="user-profile__client-info">
                        <div class="user-profile__avatar-section">
                            <div class="user-profile__avatar-container">
                                <?php
                                // Get user initials from first and last name
                                $first_name = $user_profile['first_name'] ?? '';
                                $last_name = $user_profile['last_name'] ?? '';
                                $initials = '';
                                
                                if (!empty($first_name) && !empty($last_name)) {
                                    $initials = strtoupper(substr($first_name, 0, 1) . substr($last_name, 0, 1));
                                } elseif (!empty($first_name)) {
                                    $initials = strtoupper(substr($first_name, 0, 1));
                                } elseif (!empty($last_name)) {
                                    $initials = strtoupper(substr($last_name, 0, 1));
                                } else {
                                    $initials = __('U', 'crnm_tne'); // Default if no name available
                                }
                                ?>
                                <div class="user-profile__avatar user-profile__avatar--initials" style="background-color: #6b7280; color: white; border-radius: 50%; width: 120px; height: 120px; display: flex; align-items: center; justify-content: center; font-size: 48px; font-weight: bold;">
                                    <?php echo esc_html($initials); ?>
                                </div>
                                <div class="user-profile__status-indicator"></div>
                            </div>
                        </div>

                        <div class="user-profile__client-details">
                            <h2 class="user-profile__client-name"><?php echo $user_profile['first_name'] . ' ' . $user_profile['last_name']; ?></h2>
                            <p class="user-profile__member-since"><?php printf(__('Member since %s', 'crnm_tne'), $user_profile['created_at']); ?></p>

                            <div class="user-profile__stats-grid">
                                <div class="user-profile__stat-item">
                                    <i class="fal fa-user user-profile__stat-icon"></i>
                                    <p class="user-profile__stat-label"><?php _e('Gender', 'crnm_tne'); ?></p>
                                    <p class="user-profile__stat-value"><?php echo !empty($user_profile['gender']) ? $user_profile['gender'] : __('Not specified', 'crnm_tne'); ?></p>
                                </div>
                                <div class="user-profile__stat-item">
                                    <i class="fal fa-calendar user-profile__stat-icon"></i>
                                    <p class="user-profile__stat-label"><?php _e('Age', 'crnm_tne'); ?></p>
                                    <p class="user-profile__stat-value">
                                        <?php 
                                        if (!empty($user_profile['year_of_birth'])) {
                                            $dob = new DateTime($user_profile['year_of_birth']);
                                            $now = new DateTime();
                                            $age = $now->diff($dob)->y;
                                            printf(__('%d years', 'crnm_tne'), $age);
                                        } else {
                                            _e('Not specified', 'crnm_tne');
                                        }
                                        ?>
                                    </p>
                                </div>
                                <div class="user-profile__stat-item">
                                    <i class="fal fa-bullseye user-profile__stat-icon"></i>
                                    <p class="user-profile__stat-label"><?php _e('Trainer', 'crnm_tne'); ?></p>
                                    <p class="user-profile__stat-value">
                                        <?php 
                                        if (!empty($user_profile['trainer'])) {
                                            $trainer_id = $user_profile['trainer'];
                                            $trainer_post = get_post($trainer_id);
                                            if ($trainer_post) {
                                                echo esc_html($trainer_post->post_title);
                                            } else {
                                                _e('No trainer assigned', 'crnm_tne');
                                            }
                                        } else {
                                            _e('No trainer assigned', 'crnm_tne');
                                        }
                                        ?>
                                    </p>
                                </div>
                                <div class="user-profile__stat-item">
                                    <a href="<?php echo wp_logout_url(home_url()); ?>" class="user-profile__logout-link" style="text-decoration: none;">
                                        <i class="fal fa-sign-out-alt user-profile__stat-icon"></i>
                                        <p class="user-profile__stat-label"><?php _e('Action', 'crnm_tne'); ?></p>
                                        <p class="user-profile__stat-value"><?php _e('Sign out', 'crnm_tne'); ?></p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- iOS App -->
                <div class="user-profile__card user-profile__app-banner">
                    <div class="user-profile__app-banner-content">
                        <div class="user-profile__app-banner-icon">
                        <i class="fa-brands fa-app-store"></i>
                        </div>
                        <div class="user-profile__app-banner-text">
                            <h3 class="user-profile__app-banner-title"><?php _e('Get TNoxus, the Team No Excuses app', 'crnm_tne'); ?></h3>
                            <p class="user-profile__app-banner-description">
                                <?php _e('Take your workouts anywhere with our mobile app. Track progress, access workouts, and stay motivated on the go.', 'crnm_tne'); ?>
                            </p>
                        </div>
                        <div class="user-profile__app-banner-button">
                            <a href="https://apps.apple.com/us/app/tnoxus/id6747602327" class="user-profile__download-button">
                                <i class="fa-light fa-arrow-up-right-from-square"></i>
                                <?php _e('Download on App Store', 'crnm_tne'); ?>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="user-profile__card">
                    <div class="user-profile__coming-soon">
                        <div class="user-profile__coming-soon-icon">
                            <i class="fa-duotone fa-solid fa-dumbbell"></i>
                         </div>
                         <h4 class="user-profile__coming-soon-title"><?php _e('Workout History Coming Soon!', 'crnm_tne'); ?></h4>
                         <p class="user-profile__coming-soon-text">
                             <?php _e("We're working hard to bring you a comprehensive workout history feature. Soon you'll be able to track all your past workouts, view your progress over time, and analyze your performance trends.", 'crnm_tne'); ?>
                         </p>
                    </div>
                </div>


                <?php if (false) {  // TODO: Remove this once we have a real workout history 

                    // Get workouts for this user
                    $workouts_query = new WP_Query(array(
                        'post_type' => 'workout',
                        'posts_per_page' => -1,
                        'meta_query' => array(
                            array(
                                'key' => 'client',
                                'value' => $user_profile['profile_id'],
                                'compare' => '='
                            )
                        ),
                        'orderby' => 'date',
                        'order' => 'DESC'
                    ));
                    $workouts = [];

                    if ($workouts_query->have_posts()) {
                        while ($workouts_query->have_posts()) {
                            $workouts_query->the_post();
                            $post_id = get_the_ID();
                            $workouts[] = crnm_process_workout_post($post_id);
                        }
                        // echo '<pre>';
                        // print_r($workouts);
                        // echo '</pre>';
                        wp_reset_postdata();
                    } else {
                        echo '<div class="user-profile__section-header">';
                        echo '<h3 class="user-profile__section-title">' . __('Recent Workouts', 'crnm_tne') . '</h3>';
                        echo '</div>';
                        echo '<div class="user-profile__card">';
                        echo '<p class="user-profile__no-data">' . __('No workouts found for this user.', 'crnm_tne') . '</p>';
                        echo '</div>';
                    }
                }
                ?>

                <?php if (false) {  // TODO: Remove this once we have a real workout history ?>

                <!-- Tabs -->
                <div class="user-profile__tabs-container">
                    <div class="user-profile__tabs-list">
                        <button class="user-profile__tab-trigger user-profile__tab-trigger--active" data-tab="workout-history">
                            <?php _e('Workout History', 'crnm_tne'); ?>
                        </button>
                        <button class="user-profile__tab-trigger" data-tab="progress">
                            <?php _e('Progress', 'crnm_tne'); ?>
                        </button>
                    </div>

                    <!-- Workout History Tab -->
                    <div class="user-profile__tab-content user-profile__tab-content--active" id="user-profile-workout-history">
                        <div class="user-profile__section-header">
                            <h3 class="user-profile__section-title"><?php _e('Recent Workouts', 'crnm_tne'); ?></h3>
                            <span class="user-profile__badge"><?php printf(_n('%d session', '%d sessions', count($workouts), 'crnm_tne'), count($workouts)); ?></span>
                        </div>

                        <div class="user-profile__workouts-list">
                            <?php foreach ($workouts as $workout) { 
                                // Format the date
                                $workout_date = $workout['date'];
                                $workout_date_obj = new DateTime($workout_date);
                                $workout_date_formatted = $workout_date_obj->format('M d, Y');
                                
                                // Get muscle groups for workout type
                                $muscle_names = array();
                                if (!empty($workout['muscles'])) {
                                    foreach ($workout['muscles'] as $muscle) {
                                        $muscle_names[] = $muscle['name'];
                                    }
                                }
                                $workout_type = !empty($muscle_names) ? implode(' & ', $muscle_names) : __('General Workout', 'crnm_tne');
                                
                                // Get exercise names
                                $exercise_names = array();
                                if (!empty($workout['training'])) {
                                    foreach ($workout['training'] as $training_item) {
                                        if (!empty($training_item['routine'])) {
                                            foreach ($training_item['routine'] as $routine) {
                                                if (!empty($routine['exercise'])) {
                                                    $exercise_names[] = $routine['exercise'];
                                                }
                                            }
                                        }
                                    }
                                }
                                ?>
                            <div class="user-profile__card user-profile__workout-card">
                                <div class="user-profile__workout-header">
                                    <div class="user-profile__workout-info">
                                        <h4 class="user-profile__workout-type"><?php echo esc_html($workout_type); ?></h4>
                                        <p class="user-profile__workout-date"><?php echo $workout_date_formatted; ?></p>
                                    </div>
                                    <div class="user-profile__workout-meta">
                                        <?php if ($workout['completed']) { ?>
                                            <span class="user-profile__intensity-badge user-profile__intensity-badge--completed"><?php _e('Completed', 'crnm_tne'); ?></span>
                                        <?php } else { ?>
                                            <span class="user-profile__intensity-badge user-profile__intensity-badge--pending"><?php _e('Pending', 'crnm_tne'); ?></span>
                                        <?php } ?>
                                        <?php if ($workout['in_person']) { ?>
                                            <div class="user-profile__session-type">
                                                <i class="fa-light fa-user-group-simple"></i>
                                                <span><?php _e('In Person', 'crnm_tne'); ?></span>
                                            </div>
                                        <?php } else { ?>
                                            <div class="user-profile__session-type">
                                                <i class="fa-light fa-calendar-users"></i>
                                                <span><?php _e('Remote', 'crnm_tne'); ?></span>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="user-profile__exercises-list">
                                    <?php foreach ($exercise_names as $exercise_name) { ?>
                                        <span class="user-profile__exercise-tag"><?php echo esc_html($exercise_name); ?></span>
                                    <?php } ?>
                                </div>
                                <?php if (!empty($workout['training'])) { ?>
                                <div class="user-profile__workout-details">
                                    <div class="user-profile__training-summary">
                                        <span class="user-profile__training-count"><?php printf(_n('%d training block', '%d training blocks', count($workout['training']), 'crnm_tne'), count($workout['training'])); ?></span>
                                        <?php 
                                        $total_sets = 0;
                                        foreach ($workout['training'] as $training_item) {
                                            $total_sets += $training_item['sets'] ?? 0;
                                        }
                                        if ($total_sets > 0) {
                                            printf(__('%d total sets', 'crnm_tne'), $total_sets);
                                        }
                                        ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Progress Tab -->
                    <div class="user-profile__tab-content" id="user-profile-progress">
                        <div class="user-profile__section-header">
                            <i class="fas fa-chart-line user-profile__section-icon"></i>
                            <h3 class="user-profile__section-title"><?php _e('Progress Overview', 'crnm_tne'); ?></h3>
                        </div>

                        <div class="user-profile__progress-cards">
                            <div class="user-profile__card user-profile__progress-card">
                                <div class="user-profile__progress-header">
                                    <h4 class="user-profile__progress-title"><?php _e('Weight Loss Goal', 'crnm_tne'); ?></h4>
                                    <span class="user-profile__progress-stats">12/20 lbs</span>
                                </div>
                                <div class="user-profile__progress-bar-container">
                                    <div class="user-profile__progress-bar">
                                        <div class="user-profile__progress-fill" data-width="60"></div>
                                    </div>
                                    <p class="user-profile__progress-text"><?php _e('60% Complete', 'crnm_tne'); ?></p>
                                </div>
                            </div>

                            <div class="user-profile__card user-profile__progress-card">
                                <div class="user-profile__progress-header">
                                    <h4 class="user-profile__progress-title"><?php _e('Strength Improvement', 'crnm_tne'); ?></h4>
                                    <span class="user-profile__progress-stats">75/100%</span>
                                </div>
                                <div class="user-profile__progress-bar-container">
                                    <div class="user-profile__progress-bar">
                                        <div class="user-profile__progress-fill" data-width="75"></div>
                                    </div>
                                    <p class="user-profile__progress-text"><?php _e('75% of target strength', 'crnm_tne'); ?></p>
                                </div>
                            </div>

                            <div class="user-profile__card user-profile__progress-card">
                                <div class="user-profile__progress-header">
                                    <h4 class="user-profile__progress-title"><?php _e('Cardio Endurance', 'crnm_tne'); ?></h4>
                                    <span class="user-profile__progress-stats">60/80 min</span>
                                </div>
                                <div class="user-profile__progress-bar-container">
                                    <div class="user-profile__progress-bar">
                                        <div class="user-profile__progress-fill" data-width="75"></div>
                                    </div>
                                    <p class="user-profile__progress-text"><?php _e('Can sustain cardio for 60 minutes', 'crnm_tne'); ?></p>
                                </div>
                            </div>

                            <div class="user-profile__card user-profile__progress-card">
                                <div class="user-profile__progress-header">
                                    <h4 class="user-profile__progress-title"><?php _e('Workout Consistency', 'crnm_tne'); ?></h4>
                                    <span class="user-profile__progress-stats">85%</span>
                                </div>
                                <div class="user-profile__progress-bar-container">
                                    <div class="user-profile__progress-bar">
                                        <div class="user-profile__progress-fill" data-width="85"></div>
                                    </div>
                                    <p class="user-profile__progress-text"><?php _e('Attending 85% of scheduled sessions', 'crnm_tne'); ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Achievement Card -->
                        <div class="user-profile__card user-profile__achievement-card">
                            <div class="user-profile__achievement-content">
                                <div class="user-profile__achievement-icon">🏆</div>
                                <h4 class="user-profile__achievement-title"><?php _e('Great Progress!', 'crnm_tne'); ?></h4>
                                <p class="user-profile__achievement-text">
                                    <?php printf(__("You've completed %d workouts this month. Keep up the excellent work!", 'crnm_tne'), 16); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </main>
        </div>
</div>

<?php
// Load footer scripts
wp_print_footer_scripts();
wp_footer();
?>
</body>
</html>