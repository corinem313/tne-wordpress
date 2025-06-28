<?php
// Get any stored errors
$errors = get_transient('crnm_password_reset_errors');

// Clear the errors transient
delete_transient('crnm_password_reset_errors');

// Check for success parameter
$success = isset($_GET['success']) && $_GET['success'] === '1';

// Check if we have valid reset parameters
$has_valid_params = isset($_GET['key']) && isset($_GET['login']);
$key = isset($_GET['key']) ? sanitize_text_field($_GET['key']) : '';
$login = isset($_GET['login']) ? sanitize_text_field($_GET['login']) : '';

// Verify the reset key if we have parameters
$user = null;
if ($has_valid_params) {
    $user = check_password_reset_key($key, $login);
}
?>

<div class="reset-password-container">
    <h2>Set Your Password</h2>
    
    <?php if ($success): ?>
        <div class="success-message">
            <p>Your password has been successfully reset!</p>
            <p>You can now <a href="<?php echo esc_url(home_url('/login/')); ?>">log in</a> to your account.</p>
        </div>
    <?php elseif ($errors && is_array($errors)): ?>
        <div class="error-message">
            <?php foreach ($errors as $error): ?>
                <p><?php echo esc_html($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php elseif (!$has_valid_params): ?>
        <div class="error-message">
            <p>Invalid password reset link. Please check your email for the correct link.</p>
        </div>
    <?php elseif (is_wp_error($user)): ?>
        <div class="error-message">
            <?php if ($user->get_error_code() === 'expired_key'): ?>
                <p>Your password reset link has expired. Please contact support to request a new one.</p>
            <?php else: ?>
                <p>Your password reset link appears to be invalid. Please check your email for the correct link.</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="reset-form-container">
            <p>Please enter your new password below:</p>
            
            <form method="POST" class="reset-password-form">
                <div class="form-group">
                    <label for="pass1">New Password:</label>
                    <input type="password" name="pass1" id="pass1" required minlength="6">
                    <small>Password must be at least 6 characters long.</small>
                </div>
                
                <div class="form-group">
                    <label for="pass2">Confirm New Password:</label>
                    <input type="password" name="pass2" id="pass2" required minlength="6">
                </div>
                
                <input type="hidden" name="key" value="<?php echo esc_attr($key); ?>">
                <input type="hidden" name="login" value="<?php echo esc_attr($login); ?>">
                
                <button type="submit" class="submit-button">Set Password</button>
            </form>
        </div>
    <?php endif; ?>
    
    <div class="back-to-login">
        <p><a href="<?php echo esc_url(home_url('/login/')); ?>">← Back to Login</a></p>
    </div>
</div>

<style>
.reset-password-container {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.reset-password-container h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
    font-size: 2rem;
}

.success-message {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.success-message a {
    color: #155724;
    text-decoration: underline;
}

.error-message {
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.reset-form-container {
    margin-bottom: 20px;
}

.reset-form-container p {
    margin-bottom: 20px;
    color: #666;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
    box-sizing: border-box;
}

.form-group small {
    display: block;
    margin-top: 5px;
    color: #666;
    font-size: 14px;
}

.submit-button {
    width: 100%;
    padding: 12px;
    background: #E63946;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.submit-button:hover {
    background: #d32f3d;
}

.back-to-login {
    text-align: center;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.back-to-login a {
    color: #E63946;
    text-decoration: none;
}

.back-to-login a:hover {
    text-decoration: underline;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.reset-password-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const pass1 = document.getElementById('pass1').value;
            const pass2 = document.getElementById('pass2').value;
            
            if (pass1 !== pass2) {
                e.preventDefault();
                alert('Passwords do not match. Please try again.');
                return false;
            }
            
            if (pass1.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long.');
                return false;
            }
        });
    }
});
</script> 