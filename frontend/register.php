<?php
require_once '../backend/config.php';
$page_title = 'Sign Up';
$error = '';
$success = '';

if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = sanitize($_POST['phone'] ?? '');
    $gender = sanitize($_POST['gender'] ?? '');
    $country = sanitize($_POST['country'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $captcha = sanitize($_POST['captcha'] ?? '');
    $account_type = $_POST['account_type'] ?? [];
    
    $stored_captcha = $_SESSION['captcha'] ?? '';
    
    if (empty($name) || empty($username) || empty($email) || empty($phone) || empty($gender) || empty($country) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields.';
    } elseif (strtolower($captcha) !== strtolower($stored_captcha)) {
        $error = 'Invalid captcha. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif (getUserByEmail($email)) {
        $error = 'An account with this email already exists.';
    } elseif (getUserByUsername($username)) {
        $error = 'This username is already taken. Please choose another.';
    } elseif (empty($account_type)) {
        $error = 'Please select at least one account type.';
    } else {
        $userId = createUser($name, $email, $password, $username, $phone, $gender, $country, implode(',', $account_type));
        
        if ($userId) {
            $code = createVerificationCode($userId);
            
            if ($code) {
                $emailSent = sendVerificationEmail($email, $name, $code);
                
                $_SESSION['pending_verification_user_id'] = $userId;
                $_SESSION['pending_verification_email'] = $email;
                
                if ($emailSent) {
                    redirect('verify.php');
                } else {
                    $success = 'Account created! Please check your email for verification code.';
                    redirect('verify.php');
                }
            } else {
                $error = 'Failed to generate verification code. Please try again.';
            }
        } else {
            $error = 'Failed to create account. Please try again.';
        }
    }
}

$captcha_text = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);
$_SESSION['captcha'] = $captcha_text;

$countries = [
    'Afghanistan', 'Albania', 'Algeria', 'Argentina', 'Australia', 'Austria', 'Bangladesh', 'Belgium', 'Brazil', 'Canada',
    'China', 'Colombia', 'Denmark', 'Egypt', 'Ethiopia', 'Finland', 'France', 'Germany', 'Ghana', 'Greece',
    'India', 'Indonesia', 'Iran', 'Iraq', 'Ireland', 'Israel', 'Italy', 'Japan', 'Kenya', 'Malaysia',
    'Mexico', 'Morocco', 'Netherlands', 'New Zealand', 'Nigeria', 'Norway', 'Pakistan', 'Philippines', 'Poland', 'Portugal',
    'Russia', 'Saudi Arabia', 'Singapore', 'South Africa', 'South Korea', 'Spain', 'Sweden', 'Switzerland', 'Thailand', 'Turkey',
    'UAE', 'Uganda', 'Ukraine', 'United Kingdom', 'United States', 'Vietnam', 'Zimbabwe'
];

require_once 'includes/header.php';
?>

<section class="auth-section auth-register">
    <div class="container">
        <div class="auth-card auth-card-wide">
            <div class="auth-logo">
                <img src="favicon.svg" alt="Trade Flow Globalex" class="auth-logo-img">
            </div>
            <div class="auth-header">
                <h1>Sign Up for Free</h1>
                <p>It's Free to Sign up and only takes a minute.</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required placeholder="Enter your Name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required placeholder="Enter Preferred Username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" required placeholder="Enter your phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'male') ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'female') ? 'selected' : ''; ?>>Female</option>
                            <option value="other" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="country">Country</label>
                        <select id="country" name="country" required>
                            <option value="">Select Country</option>
                            <?php foreach ($countries as $c): ?>
                                <option value="<?php echo htmlspecialchars($c); ?>" <?php echo (isset($_POST['country']) && $_POST['country'] === $c) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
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
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm Password">
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                                <svg class="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="captcha-row">
                    <div class="captcha-display"><?php echo $captcha_text; ?></div>
                    <div class="form-group captcha-input-group">
                        <input type="text" id="captcha" name="captcha" required placeholder="Enter Captcha">
                    </div>
                </div>
                
                <div class="account-type-section">
                    <label class="account-type-label">Account Type</label>
                    <div class="account-type-options">
                        <label class="checkbox-option">
                            <input type="checkbox" name="account_type[]" value="binary" <?php echo (isset($_POST['account_type']) && in_array('binary', $_POST['account_type'])) ? 'checked' : ''; ?>>
                            <span>Binary Option Trading</span>
                        </label>
                        <label class="checkbox-option">
                            <input type="checkbox" name="account_type[]" value="forex" <?php echo (isset($_POST['account_type']) && in_array('forex', $_POST['account_type'])) ? 'checked' : ''; ?>>
                            <span>Forex Trading</span>
                        </label>
                        <label class="checkbox-option">
                            <input type="checkbox" name="account_type[]" value="stock" <?php echo (isset($_POST['account_type']) && in_array('stock', $_POST['account_type'])) ? 'checked' : ''; ?>>
                            <span>Stock Trading</span>
                        </label>
                        <label class="checkbox-option">
                            <input type="checkbox" name="account_type[]" value="crypto" <?php echo (isset($_POST['account_type']) && in_array('crypto', $_POST['account_type'])) ? 'checked' : ''; ?>>
                            <span>CryptoCurrency Investment</span>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-cyan btn-full">Register</button>
            </form>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Sign In</a></p>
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
