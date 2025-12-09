<?php
require_once '../backend/config.php';
$page_title = 'Withdraw';

requireLogin();
requireVerified();

$user = getCurrentUser();
if (!$user) {
    redirect('login.php');
}

$user_balance = getUserBalance($user['id']);
$current_balance = floatval($user_balance['balance'] ?? 0);
$pending = getPendingTransactions($user['id']);
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount'] ?? 0);
    $method = trim($_POST['method'] ?? '');
    $wallet = trim($_POST['wallet'] ?? '');
    
    if ($amount < 10) {
        $error = 'Minimum withdrawal amount is $10';
    } elseif ($amount > $current_balance) {
        $error = 'Insufficient balance for this withdrawal';
    } elseif (empty($method)) {
        $error = 'Please select a withdrawal method';
    } elseif (empty($wallet)) {
        $error = 'Please enter your wallet address or account details';
    } else {
        $txId = createTransaction($user['id'], 'withdrawal', $amount, "Withdrawal via $method to $wallet");
        if ($txId) {
            $success = "Withdrawal request of $" . number_format($amount, 2) . " submitted successfully. Your withdrawal will be processed within 24-48 hours.";
            $pending = getPendingTransactions($user['id']);
        } else {
            $error = 'Failed to submit withdrawal request. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body class="dashboard-body">
    <div class="dashboard-wrapper">
        <aside class="dashboard-sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="logo">
                    <span class="logo-icon">TF</span>
                    <span class="logo-text">Trade Flow</span>
                </a>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="dashboard.php">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="deposit.php">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14M5 12l7-7 7 7"></path>
                            </svg>
                            Deposit
                        </a>
                    </li>
                    <li class="active">
                        <a href="withdraw.php">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 19V5M5 12l7 7 7-7"></path>
                            </svg>
                            Withdraw
                        </a>
                    </li>
                    <li>
                        <a href="transactions.php">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 3v18h18"></path>
                                <path d="M18 17l-5-5-4 4-4-4"></path>
                            </svg>
                            Transactions
                        </a>
                    </li>
                    <li>
                        <a href="profile.php">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="7" r="4"></circle>
                                <path d="M5 21v-2a7 7 0 0114 0v2"></path>
                            </svg>
                            Profile
                        </a>
                    </li>
                    <li>
                        <a href="settings.php">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z"></path>
                            </svg>
                            Settings
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <a href="logout.php" class="logout-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"></path>
                        <polyline points="16,17 21,12 16,7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Logout
                </a>
            </div>
        </aside>
        
        <main class="dashboard-main">
            <header class="dashboard-header">
                <div class="header-left">
                    <button class="mobile-sidebar-toggle">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h1>Withdraw Funds</h1>
                </div>
                <div class="header-right">
                    <div class="user-menu">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>
                        <span class="user-name"><?php echo htmlspecialchars($user['name']); ?></span>
                    </div>
                </div>
            </header>
            
            <div class="dashboard-content">
                <div class="balance-cards" style="margin-bottom: 30px;">
                    <div class="balance-card main-balance">
                        <div class="balance-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                        </div>
                        <div class="balance-info">
                            <span class="balance-label">Available Balance</span>
                            <span class="balance-amount">$<?php echo number_format($current_balance, 2); ?></span>
                        </div>
                    </div>
                </div>
                
                <?php if ($success): ?>
                <div class="alert alert-success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path>
                        <polyline points="22,4 12,14.01 9,11.01"></polyline>
                    </svg>
                    <?php echo $success; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                <div class="alert alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                    <?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <div class="form-section">
                    <h2>Request Withdrawal</h2>
                    <form method="POST" class="withdraw-form">
                        <div class="form-group">
                            <label for="amount">Amount (USD)</label>
                            <div class="input-with-icon">
                                <span class="input-icon">$</span>
                                <input type="number" id="amount" name="amount" min="10" max="<?php echo $current_balance; ?>" step="0.01" placeholder="Enter amount" required>
                            </div>
                            <span class="form-hint">Minimum withdrawal: $10.00 | Available: $<?php echo number_format($current_balance, 2); ?></span>
                        </div>
                        
                        <div class="form-group">
                            <label>Select Withdrawal Method</label>
                            <div class="payment-methods">
                                <label class="payment-option">
                                    <input type="radio" name="method" value="Bitcoin" required>
                                    <div class="payment-card">
                                        <div class="payment-icon btc">
                                            <svg viewBox="0 0 24 24" fill="currentColor" width="24" height="24">
                                                <path d="M23.638 14.904c-1.602 6.43-8.113 10.34-14.542 8.736C2.67 22.05-1.244 15.525.362 9.105 1.962 2.67 8.475-1.243 14.9.358c6.43 1.605 10.342 8.115 8.738 14.546z"/>
                                                <path fill="white" d="M14.393 10.082c.235-1.566-.956-2.408-2.584-2.97l.528-2.12-1.29-.32-.514 2.064c-.339-.084-.687-.165-1.034-.244l.518-2.077-1.289-.321-.528 2.118a42.3 42.3 0 01-.825-.193l.001-.007-1.779-.444-.343 1.378s.956.219.937.233c.523.13.617.479.602.754l-.603 2.42c.036.01.083.023.134.045l-.136-.034-.845 3.39c-.064.159-.227.397-.593.306.013.02-.937-.234-.937-.234l-.64 1.478 1.68.418c.312.079.618.16.92.238l-.534 2.142 1.288.321.528-2.12c.352.095.694.182 1.028.265l-.526 2.108 1.29.321.534-2.138c2.2.416 3.855.249 4.551-1.741.561-1.601-.028-2.525-1.186-3.127.843-.194 1.478-.749 1.648-1.894zm-2.95 4.135c-.398 1.601-3.094.736-3.968.519l.708-2.84c.874.218 3.68.65 3.26 2.32zm.4-4.156c-.364 1.457-2.608.717-3.337.535l.642-2.575c.73.182 3.076.522 2.695 2.04z"/>
                                            </svg>
                                        </div>
                                        <span>Bitcoin</span>
                                    </div>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="method" value="Ethereum">
                                    <div class="payment-card">
                                        <div class="payment-icon eth">
                                            <svg viewBox="0 0 24 24" fill="currentColor" width="24" height="24">
                                                <path d="M12 1.5l-6.75 11.25L12 16.5l6.75-3.75L12 1.5zM12 22.5l6.75-9.75L12 16.5l-6.75-3.75L12 22.5z"/>
                                            </svg>
                                        </div>
                                        <span>Ethereum</span>
                                    </div>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="method" value="USDT">
                                    <div class="payment-card">
                                        <div class="payment-icon usdt">
                                            <svg viewBox="0 0 24 24" fill="currentColor" width="24" height="24">
                                                <circle cx="12" cy="12" r="10"/>
                                                <path fill="white" d="M13.5 12.5v3.5h-3v-3.5h-4v-2h4V8h-2.5V6h8v2h-2.5v2.5h4v2h-4z"/>
                                            </svg>
                                        </div>
                                        <span>USDT</span>
                                    </div>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="method" value="Bank Transfer">
                                    <div class="payment-card">
                                        <div class="payment-icon bank">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24">
                                                <path d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 14v3M12 14v3M16 14v3"/>
                                            </svg>
                                        </div>
                                        <span>Bank Transfer</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="wallet">Wallet Address / Account Details</label>
                            <input type="text" id="wallet" name="wallet" placeholder="Enter your wallet address or bank account details" required>
                            <span class="form-hint">Please double-check your withdrawal address. Funds sent to wrong addresses cannot be recovered.</span>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-full">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                                <path d="M12 19V5M5 12l7 7 7-7"></path>
                            </svg>
                            Submit Withdrawal Request
                        </button>
                    </form>
                </div>
                
                <div class="info-box warning">
                    <h3>Withdrawal Information</h3>
                    <ul>
                        <li>Minimum withdrawal amount is $10.00</li>
                        <li>Cryptocurrency withdrawals are typically processed within 24 hours</li>
                        <li>Bank transfers may take 3-5 business days to arrive</li>
                        <li>All withdrawals are subject to security verification</li>
                        <li>Always verify your withdrawal address before submitting</li>
                    </ul>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        document.querySelector('.mobile-sidebar-toggle')?.addEventListener('click', function() {
            document.querySelector('.dashboard-sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>
