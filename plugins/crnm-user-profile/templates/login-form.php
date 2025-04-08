<?php
if (is_user_logged_in()) {
    wp_redirect(home_url('/profile/' . get_current_user_id() . '/'));
    exit;
}
?>

<div class="login-container">
    <h2>Login</h2>
    <?php if (isset($_GET['login']) && $_GET['login'] == 'failed'): ?>
        <p class="error-message">Invalid login credentials. Please try again.</p>
    <?php endif; ?>
    
    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST">
        <input type="hidden" name="action" value="crnm_user_login">
        
        <label for="email">Email:</label>
        <input type="email" name="email" required>
        
        <label for="password">Password:</label>
        <input type="password" name="password" required>
        
        <button type="submit">Login</button>
    </form>
</div>