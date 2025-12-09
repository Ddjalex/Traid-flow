<?php
require_once '../backend/config.php';
$page_title = 'Verify Email';
$error = '';
$success = '';

$userId = $_SESSION['pending_verification_user_id'] ?? null;
$email = $_SESSION['pending_verification_email'] ?? null;

if (!$userId || !$email) {
    if (isLoggedIn()) {
        $user = getCurrentUser();
        if ($user && !$user['is_verified']) {
            $userId = $user['id'];
            $email = $user['email'];
        } else {
            redirect('index.php');
        }
    } else {
        redirect('login.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['resend'])) {
        $user = getUserById($userId);
        if ($user) {
            $code = createVerificationCode($userId);
            if ($code && sendVerificationEmail($email, $user['name'], $code)) {
                $success = 'A new verification code has been sent to your email.';
            } else {
                $error = 'Failed to send verification code. Please try again.';
            }
        }
    } else {
        $code1 = $_POST['code1'] ?? '';
        $code2 = $_POST['code2'] ?? '';
        $code3 = $_POST['code3'] ?? '';
        $code4 = $_POST['code4'] ?? '';
        $code5 = $_POST['code5'] ?? '';
        $code6 = $_POST['code6'] ?? '';
        
        $code = $code1 . $code2 . $code3 . $code4 . $code5 . $code6;
        
        if (strlen($code) !== 6) {
            $error = 'Please enter the complete 6-digit verification code.';
        } elseif (verifyCode($userId, $code)) {
            $_SESSION['user_id'] = $userId;
            unset($_SESSION['pending_verification_user_id']);
            unset($_SESSION['pending_verification_email']);
            
            flashMessage('success', 'Email verified successfully! Welcome to Trade Flow Globalex.');
            redirect('dashboard.php');
        } else {
            $error = 'Invalid or expired verification code. Please try again or request a new code.';
        }
    }
}

require_once 'includes/header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-card">
            <div class="auth-header verification-section">
                <div style="margin-bottom: 24px;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--primary);">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>
                <h1>Verify Your Email</h1>
                <p>We sent a 6-digit verification code to<br><strong><?php echo htmlspecialchars($email); ?></strong></p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form">
                <div class="verification-code-inputs">
                    <input type="text" name="code1" maxlength="1" pattern="[0-9]" inputmode="numeric" required autofocus>
                    <input type="text" name="code2" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                    <input type="text" name="code3" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                    <input type="text" name="code4" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                    <input type="text" name="code5" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                    <input type="text" name="code6" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Verify Email</button>
            </form>
            
            <div class="resend-link">
                <p>Didn't receive the code?</p>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="resend" value="1">
                    <button type="submit" style="background: none; border: none; color: var(--primary-light); cursor: pointer; font-weight: 500; font-size: 14px;">Resend Code</button>
                </form>
            </div>
            
            <div class="auth-footer">
                <p><a href="register.php">Use a different email address</a></p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
