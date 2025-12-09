<?php
require_once '../backend/config.php';
$page_title = 'Dashboard';

requireLogin();
requireVerified();

$user = getCurrentUser();
if (!$user) {
    redirect('login.php');
}

$user_balance = getUserBalance($user['id']);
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
    <script src="https://s3.tradingview.com/tv.js"></script>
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
                    <li class="active">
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
                    <li>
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
                    <h1>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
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
                <div class="balance-cards">
                    <div class="balance-card main-balance">
                        <div class="balance-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                        </div>
                        <div class="balance-info">
                            <span class="balance-label">Total Balance</span>
                            <span class="balance-amount">$<?php echo number_format($user_balance['balance'] ?? 0, 2); ?></span>
                        </div>
                    </div>
                    
                    <div class="balance-card">
                        <div class="balance-icon deposit-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14M5 12l7-7 7 7"></path>
                            </svg>
                        </div>
                        <div class="balance-info">
                            <span class="balance-label">Total Deposits</span>
                            <span class="balance-amount">$<?php echo number_format($user_balance['total_deposits'] ?? 0, 2); ?></span>
                        </div>
                    </div>
                    
                    <div class="balance-card">
                        <div class="balance-icon withdraw-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 19V5M5 12l7 7 7-7"></path>
                            </svg>
                        </div>
                        <div class="balance-info">
                            <span class="balance-label">Total Withdrawals</span>
                            <span class="balance-amount">$<?php echo number_format($user_balance['total_withdrawals'] ?? 0, 2); ?></span>
                        </div>
                    </div>
                    
                    <div class="balance-card">
                        <div class="balance-icon profit-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="23,6 13.5,15.5 8.5,10.5 1,18"></polyline>
                                <polyline points="17,6 23,6 23,12"></polyline>
                            </svg>
                        </div>
                        <div class="balance-info">
                            <span class="balance-label">Total Profit</span>
                            <span class="balance-amount profit">$<?php echo number_format($user_balance['total_profit'] ?? 0, 2); ?></span>
                        </div>
                    </div>
                </div>

                <div class="trading-grid">
                    <div class="chart-section">
                        <div class="section-header">
                            <h2>Live Chart</h2>
                            <select id="chartSymbol" class="chart-symbol-select">
                                <option value="NASDAQ:AMZN">AMZN</option>
                                <option value="NASDAQ:AAPL">AAPL</option>
                                <option value="NASDAQ:GOOGL">GOOGL</option>
                                <option value="NASDAQ:TSLA">TSLA</option>
                                <option value="NASDAQ:NVDA">NVDA</option>
                                <option value="BINANCE:BTCUSDT">BTC/USDT</option>
                                <option value="BINANCE:ETHUSDT">ETH/USDT</option>
                                <option value="FX:EURUSD">EUR/USD</option>
                            </select>
                        </div>
                        <div id="tv_chart"></div>
                    </div>

                    <div class="trading-panel">
                        <div class="section-header">
                            <h2>Place Trade</h2>
                        </div>
                        <form id="tradeForm" class="trade-form">
                            <div class="form-group">
                                <label>Asset Type</label>
                                <div class="asset-type-buttons">
                                    <button type="button" class="asset-btn active" data-type="crypto">Crypto</button>
                                    <button type="button" class="asset-btn" data-type="forex">Forex</button>
                                    <button type="button" class="asset-btn" data-type="stocks">Stocks</button>
                                </div>
                                <input type="hidden" name="asset_type" id="assetType" value="crypto">
                            </div>

                            <div class="form-group">
                                <label>Asset Pair</label>
                                <select name="pair" id="assetPair" required>
                                    <option value="BTC/USDT">BTC/USDT</option>
                                    <option value="ETH/USDT">ETH/USDT</option>
                                    <option value="XRP/USDT">XRP/USDT</option>
                                    <option value="SOL/USDT">SOL/USDT</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Amount ($)</label>
                                <input type="number" name="amount" id="tradeAmount" min="10" step="1" value="100" required>
                            </div>

                            <div class="form-group">
                                <label>Leverage</label>
                                <div class="leverage-buttons">
                                    <button type="button" class="leverage-btn" data-leverage="5">5x</button>
                                    <button type="button" class="leverage-btn active" data-leverage="10">10x</button>
                                    <button type="button" class="leverage-btn" data-leverage="25">25x</button>
                                    <button type="button" class="leverage-btn" data-leverage="50">50x</button>
                                    <button type="button" class="leverage-btn" data-leverage="100">100x</button>
                                </div>
                                <input type="hidden" name="leverage" id="leverage" value="10">
                            </div>

                            <div class="form-group">
                                <label>Duration: <span id="durationValue">5</span> min</label>
                                <input type="range" name="duration" id="duration" min="1" max="60" value="5" class="duration-slider">
                            </div>

                            <div class="trade-buttons">
                                <button type="submit" class="trade-btn buy" data-side="buy">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 19V5M5 12l7-7 7 7"></path>
                                    </svg>
                                    Buy / Long
                                </button>
                                <button type="submit" class="trade-btn sell" data-side="sell">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 5v14M5 12l7 7 7-7"></path>
                                    </svg>
                                    Sell / Short
                                </button>
                            </div>
                            <input type="hidden" name="side" id="tradeSide" value="">
                        </form>
                        <div id="tradeMessage" class="trade-message"></div>
                    </div>
                </div>

                <div class="markets-grid">
                    <div class="market-section">
                        <div class="section-header">
                            <h2>Cryptocurrency Market</h2>
                            <span class="refresh-timer" id="cryptoTimer">Refreshing in 60s</span>
                        </div>
                        <div class="table-responsive">
                            <table class="market-table" id="cryptoTable">
                                <thead>
                                    <tr>
                                        <th>Coin</th>
                                        <th>Price</th>
                                        <th>24h Change</th>
                                        <th>Market Cap</th>
                                        <th>Circulating Supply</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td colspan="5" class="loading">Loading crypto data...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="market-section">
                        <div class="section-header">
                            <h2>Stock Market</h2>
                            <span class="refresh-timer" id="stockTimer">Refreshing in 60s</span>
                        </div>
                        <div class="table-responsive">
                            <table class="market-table" id="stockTable">
                                <thead>
                                    <tr>
                                        <th>Symbol</th>
                                        <th>Price</th>
                                        <th>Change</th>
                                        <th>% Change</th>
                                        <th>Open</th>
                                        <th>High</th>
                                        <th>Low</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td colspan="7" class="loading">Loading stock data...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        document.querySelector('.mobile-sidebar-toggle')?.addEventListener('click', function() {
            document.querySelector('.dashboard-sidebar').classList.toggle('active');
        });

        let tvWidget;
        function loadChart(symbol) {
            if (tvWidget) {
                tvWidget.remove();
            }
            tvWidget = new TradingView.widget({
                "width": "100%",
                "height": 400,
                "symbol": symbol,
                "interval": "15",
                "timezone": "Etc/UTC",
                "theme": "dark",
                "style": "1",
                "locale": "en",
                "toolbar_bg": "#1a2332",
                "enable_publishing": false,
                "hide_top_toolbar": false,
                "hide_legend": false,
                "save_image": false,
                "container_id": "tv_chart",
                "backgroundColor": "#1a2332"
            });
        }
        loadChart('NASDAQ:AMZN');

        document.getElementById('chartSymbol').addEventListener('change', function() {
            loadChart(this.value);
        });

        function fetchCryptoData() {
            fetch('api/crypto.php')
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        console.error(data.error);
                        return;
                    }
                    const tbody = document.querySelector('#cryptoTable tbody');
                    tbody.innerHTML = data.slice(0, 10).map(coin => `
                        <tr>
                            <td class="coin-cell">
                                <img src="${coin.image}" alt="${coin.name}" width="24" height="24">
                                <span>${coin.name}</span>
                                <small>${coin.symbol}</small>
                            </td>
                            <td>$${parseFloat(coin.price).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 6})}</td>
                            <td class="${coin.price_change_24h >= 0 ? 'positive' : 'negative'}">
                                ${coin.price_change_24h >= 0 ? '+' : ''}${parseFloat(coin.price_change_24h).toFixed(2)}%
                            </td>
                            <td>$${formatNumber(coin.market_cap)}</td>
                            <td>${formatNumber(coin.circulating_supply)}</td>
                        </tr>
                    `).join('');
                })
                .catch(err => console.error('Crypto fetch error:', err));
        }

        function fetchStockData() {
            fetch('api/stocks.php')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.querySelector('#stockTable tbody');
                    tbody.innerHTML = data.map(stock => `
                        <tr>
                            <td><strong>${stock.symbol}</strong></td>
                            <td>$${parseFloat(stock.price).toFixed(2)}</td>
                            <td class="${stock.change >= 0 ? 'positive' : 'negative'}">
                                ${stock.change >= 0 ? '+' : ''}${parseFloat(stock.change).toFixed(2)}
                            </td>
                            <td class="${parseFloat(stock.change_percent) >= 0 ? 'positive' : 'negative'}">
                                ${parseFloat(stock.change_percent) >= 0 ? '+' : ''}${parseFloat(stock.change_percent).toFixed(2)}%
                            </td>
                            <td>$${parseFloat(stock.open).toFixed(2)}</td>
                            <td>$${parseFloat(stock.high).toFixed(2)}</td>
                            <td>$${parseFloat(stock.low).toFixed(2)}</td>
                        </tr>
                    `).join('');
                })
                .catch(err => console.error('Stock fetch error:', err));
        }

        function formatNumber(num) {
            if (num >= 1e12) return (num / 1e12).toFixed(2) + 'T';
            if (num >= 1e9) return (num / 1e9).toFixed(2) + 'B';
            if (num >= 1e6) return (num / 1e6).toFixed(2) + 'M';
            if (num >= 1e3) return (num / 1e3).toFixed(2) + 'K';
            return num?.toLocaleString() || '0';
        }

        fetchCryptoData();
        fetchStockData();

        let cryptoTimer = 60, stockTimer = 60;
        setInterval(() => {
            cryptoTimer--;
            document.getElementById('cryptoTimer').textContent = `Refreshing in ${cryptoTimer}s`;
            if (cryptoTimer <= 0) {
                fetchCryptoData();
                cryptoTimer = 60;
            }
        }, 1000);

        setInterval(() => {
            stockTimer--;
            document.getElementById('stockTimer').textContent = `Refreshing in ${stockTimer}s`;
            if (stockTimer <= 0) {
                fetchStockData();
                stockTimer = 60;
            }
        }, 1000);

        const assetPairs = {
            crypto: ['BTC/USDT', 'ETH/USDT', 'XRP/USDT', 'SOL/USDT', 'BNB/USDT', 'ADA/USDT'],
            forex: ['EUR/USD', 'GBP/USD', 'USD/JPY', 'AUD/USD', 'USD/CAD', 'NZD/USD'],
            stocks: ['AAPL', 'GOOGL', 'AMZN', 'TSLA', 'NVDA', 'MSFT']
        };

        document.querySelectorAll('.asset-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.asset-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const type = this.dataset.type;
                document.getElementById('assetType').value = type;
                
                const pairSelect = document.getElementById('assetPair');
                pairSelect.innerHTML = assetPairs[type].map(p => `<option value="${p}">${p}</option>`).join('');
            });
        });

        document.querySelectorAll('.leverage-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.leverage-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('leverage').value = this.dataset.leverage;
            });
        });

        document.getElementById('duration').addEventListener('input', function() {
            document.getElementById('durationValue').textContent = this.value;
        });

        document.querySelectorAll('.trade-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('tradeSide').value = this.dataset.side;
                submitTrade();
            });
        });

        function submitTrade() {
            const form = document.getElementById('tradeForm');
            const formData = new FormData(form);
            const messageDiv = document.getElementById('tradeMessage');

            fetch('api/trade.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    messageDiv.className = 'trade-message success';
                    messageDiv.textContent = data.message;
                } else {
                    messageDiv.className = 'trade-message error';
                    messageDiv.textContent = data.error || 'Trade failed';
                }
                setTimeout(() => messageDiv.textContent = '', 5000);
            })
            .catch(err => {
                messageDiv.className = 'trade-message error';
                messageDiv.textContent = 'Connection error';
            });
        }
    </script>
</body>
</html>
