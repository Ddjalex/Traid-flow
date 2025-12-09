<?php
require_once '../backend/config.php';
$page_title = 'Login';
$error = '';
$success = '';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$flash = getFlashMessage();
if ($flash) {
    if ($flash['type'] === 'success') {
        $success = $flash['message'];
    } else {
        $error = $flash['message'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $user = verifyLogin($email, $password);
        
        if ($user) {
            if (!$user['is_verified']) {
                $_SESSION['pending_verification_user_id'] = $user['id'];
                $_SESSION['pending_verification_email'] = $user['email'];
                
                $code = createVerificationCode($user['id']);
                if ($code) {
                    sendVerificationEmail($email, $user['name'], $code);
                }
                
                flashMessage('info', 'Please verify your email to continue.');
                redirect('verify.php');
            }
            
            $_SESSION['user_id'] = $user['id'];
            redirect('dashboard.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

require_once 'includes/header.php';
?>

<section class="auth-section auth-login">
    <div class="container">
        <div class="auth-card">
            <div class="auth-logo">
                <img src="favicon.svg" alt="Trade Flow Globalex" class="auth-logo-img">
            </div>
            <div class="auth-header">
                <h1>Sign In</h1>
                <p>Sign in to start trading crypto, forex and stocks.</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">Email or Username</label>
                    <input type="text" id="email" name="email" required placeholder="Enter your email or username" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password" name="password" required placeholder="Enter your password">
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <svg class="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-cyan btn-full">Sign In</button>
            </form>
            
            <div class="auth-links">
                <a href="#" class="forgot-link">Forgot password?</a>
            </div>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register Here</a></p>
            </div>
        </div>
    </div>
</section>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    field.type = field.type === 'password' ? 'text' : 'password';
}
</script>

<?php require_once 'includes/footer.php'; ?>
