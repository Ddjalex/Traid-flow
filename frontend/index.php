<?php
require_once '../backend/config.php';
$page_title = 'Home';
require_once 'includes/header.php';
?>

<section class="hero-section">
    <div class="hero-slider">
        <div class="hero-slide active" style="background: linear-gradient(135deg, #0f1419 0%, #1a2332 100%);">
            <div class="container">
                <div class="hero-content">
                    <h1>Access a wealth of trading opportunities</h1>
                    <p>Trusting in the security of the Global leader in broker, more than 3 million products are waiting for you.</p>
                    <a href="register.php" class="btn btn-primary btn-lg">Start Trading</a>
                </div>
            </div>
        </div>
        <div class="hero-slide" style="background: linear-gradient(135deg, #1a2332 0%, #2d3a4f 100%);">
            <div class="container">
                <div class="hero-content">
                    <h1>Physical stocks with zero commission</h1>
                    <p>Trusting in the security of the Global leader in broker, more than 3 million products are waiting for you.</p>
                    <a href="register.php" class="btn btn-primary btn-lg">Start Trading</a>
                </div>
            </div>
        </div>
        <div class="hero-slide" style="background: linear-gradient(135deg, #2d3a4f 0%, #0f1419 100%);">
            <div class="container">
                <div class="hero-content">
                    <h1>Trading environment with the best pricing</h1>
                    <p>Trusting in the security of the Global leader in broker, more than 3 million products are waiting for you.</p>
                    <a href="register.php" class="btn btn-primary btn-lg">Start Trading</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="stats-header">
            <h2>Experience superior trading conditions</h2>
            <p>1000+ opportunities to trade, tight spreads, transparent pricing, powerful platforms. Backed by unmatched support.</p>
        </div>
        <div class="stats-grid">
            <div class="stat-card animate-on-scroll">
                <div class="stat-value">&lt;14ms</div>
                <div class="stat-label">Ultra-fast Execution</div>
            </div>
            <div class="stat-card animate-on-scroll">
                <div class="stat-value">1:200</div>
                <div class="stat-label">Maximum Leverage</div>
            </div>
            <div class="stat-card animate-on-scroll">
                <div class="stat-value">2100+</div>
                <div class="stat-label">Trading Instruments</div>
            </div>
        </div>
    </div>
</section>

<section class="ticker-section">
    <div class="ticker-wrapper">
        <div class="ticker-track">
            <div class="ticker-item"><span class="ticker-symbol">XAUUSD</span><span class="ticker-price">2,120.67</span><span class="ticker-change positive">(+3.40%)</span></div>
            <div class="ticker-item"><span class="ticker-symbol">BTCUSD</span><span class="ticker-price">67,244.97</span><span class="ticker-change positive">(+2.70%)</span></div>
            <div class="ticker-item"><span class="ticker-symbol">ETHUSD</span><span class="ticker-price">3,160.87</span><span class="ticker-change positive">(+5.01%)</span></div>
            <div class="ticker-item"><span class="ticker-symbol">AAPL</span><span class="ticker-price">189.30</span><span class="ticker-change positive">(+1.20%)</span></div>
            <div class="ticker-item"><span class="ticker-symbol">EURUSD</span><span class="ticker-price">1.0821</span><span class="ticker-change negative">(-0.30%)</span></div>
            <div class="ticker-item"><span class="ticker-symbol">GBPUSD</span><span class="ticker-price">1.2678</span><span class="ticker-change positive">(+1.08%)</span></div>
        </div>
    </div>
</section>

<section class="features-section">
    <div class="container">
        <div class="section-header">
            <h2>Best-in-class forex execution</h2>
            <p>Access Tier-1 liquidity to receive higher fill-rates and significant price improvements.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <h3>Tier 1 Liquidity</h3>
                <p>High-frequency traders require optimal conditions, while brokers aggregate liquidity from multiple Tier 1 providers for competitive retail trading.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <h3>Safe and Secure</h3>
                <p>Regulated brokers, secure transactions, segregated accounts, and risk management tools to protect traders' funds and personal information.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                        <line x1="8" y1="21" x2="16" y2="21"/>
                        <line x1="12" y1="17" x2="12" y2="21"/>
                    </svg>
                </div>
                <h3>Innovative Platform</h3>
                <p>An innovative forex platform integrates advanced tools for trading, including charting, automation, fast execution, and market analysis.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>
                <h3>Low Commissions</h3>
                <p>Trade Flow Globalex offers $0 commission on Gold trades, featuring tight spreads, zero commission, and award-winning customer service.</p>
            </div>
        </div>
    </div>
</section>

<section class="markets-section" id="markets">
    <div class="container">
        <div class="section-header">
            <h2>Live prices on popular markets</h2>
            <p>Inform your decisions with timely dispatches from our team of global analysts.</p>
        </div>
        <div class="markets-grid">
            <div class="market-card animate-on-scroll">
                <div class="market-pair">
                    <span class="flag">EU</span><span class="flag">US</span>
                    <span class="pair-name">EUR/USD</span>
                </div>
                <div class="market-price">1.0856</div>
                <div class="market-change positive">+0.12%</div>
            </div>
            <div class="market-card animate-on-scroll">
                <div class="market-pair">
                    <span class="flag">GB</span><span class="flag">US</span>
                    <span class="pair-name">GBP/USD</span>
                </div>
                <div class="market-price">1.2734</div>
                <div class="market-change positive">+0.17%</div>
            </div>
            <div class="market-card animate-on-scroll">
                <div class="market-pair">
                    <span class="flag">US</span><span class="flag">JP</span>
                    <span class="pair-name">USD/JPY</span>
                </div>
                <div class="market-price">150.42</div>
                <div class="market-change positive">+0.15%</div>
            </div>
            <div class="market-card animate-on-scroll">
                <div class="market-pair">
                    <span class="flag">US</span><span class="flag">CH</span>
                    <span class="pair-name">USD/CHF</span>
                </div>
                <div class="market-price">0.8812</div>
                <div class="market-change negative">-0.10%</div>
            </div>
            <div class="market-card animate-on-scroll">
                <div class="market-pair">
                    <span class="flag">AU</span><span class="flag">US</span>
                    <span class="pair-name">AUD/USD</span>
                </div>
                <div class="market-price">0.6543</div>
                <div class="market-change positive">+0.30%</div>
            </div>
            <div class="market-card animate-on-scroll">
                <div class="market-pair">
                    <span class="flag">US</span><span class="flag">CA</span>
                    <span class="pair-name">USD/CAD</span>
                </div>
                <div class="market-price">1.3678</div>
                <div class="market-change negative">-0.12%</div>
            </div>
        </div>
    </div>
</section>

<section class="traders-section">
    <div class="container">
        <div class="traders-content">
            <div class="traders-image">
                <img src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=600" alt="Trading Dashboard">
            </div>
            <div class="traders-info">
                <h2>Join a club of more than 480,000 traders</h2>
                <div class="trading-types">
                    <div class="trading-type">
                        <h4>Stocks</h4>
                        <p>Forex brings the opportunity of the world's largest, most liquid market. We elevate your trading with wide range of currency pairs, competitive spreads, powerful tools.</p>
                    </div>
                    <div class="trading-type">
                        <h4>Cryptocurrency</h4>
                        <p>Cryptocurrency Contract For Difference (CFDs) allow traders to speculate on the price movements of cryptocurrencies.</p>
                    </div>
                    <div class="trading-type">
                        <h4>Metals</h4>
                        <p>Trade price movements on highly-traded metals like gold and silver, through CFD solutions.</p>
                    </div>
                    <div class="trading-type">
                        <h4>Commodity CFDs</h4>
                        <p>Commodity CFDs allow traders to speculate on commodities like oil, gold, silver, natural gas without owning the underlying assets.</p>
                    </div>
                </div>
                <a href="register.php" class="btn btn-primary btn-lg">Join Now!</a>
            </div>
        </div>
    </div>
</section>

<section class="testimonial-section">
    <div class="container">
        <div class="testimonial-card">
            <blockquote>"When something is important enough, you do it even if the odds are not in your favor."</blockquote>
            <div class="testimonial-author">
                <div class="author-avatar">EM</div>
                <div class="author-info">
                    <strong>Elon Musk</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="partners-section">
    <div class="container">
        <h6 class="partners-title">Featured on</h6>
        <div class="partners-grid">
            <div class="partner-logo">AWS</div>
            <div class="partner-logo">Cloudflare</div>
            <div class="partner-logo">Jumio</div>
            <div class="partner-logo">Ledger</div>
        </div>
    </div>
</section>

<section class="platform-section">
    <div class="container">
        <div class="platform-content">
            <div class="platform-info">
                <h2>Platform by traders, for traders</h2>
                <p>Seize your opportunity, with technology built designed to ensure that your deal goes through.</p>
                <div class="app-buttons">
                    <a href="#" class="app-btn">
                        <span class="app-icon">A</span>
                        <span class="app-text"><small>Download on the</small>App Store</span>
                    </a>
                    <a href="#" class="app-btn">
                        <span class="app-icon">G</span>
                        <span class="app-text"><small>Get it on</small>Google Play</span>
                    </a>
                </div>
                <div class="awards-grid">
                    <div class="award-card">
                        <div class="award-icon">*</div>
                        <div class="award-text">
                            <strong>Best Forex Broker</strong>
                            <small>TradeOn Summit 2020</small>
                        </div>
                    </div>
                    <div class="award-card">
                        <div class="award-icon">*</div>
                        <div class="award-text">
                            <strong>Best ECN Broker</strong>
                            <small>Forex Expo Dubai 2016</small>
                        </div>
                    </div>
                    <div class="award-card">
                        <div class="award-icon">*</div>
                        <div class="award-text">
                            <strong>Best Trading App</strong>
                            <small>London Summit 2019</small>
                        </div>
                    </div>
                    <div class="award-card">
                        <div class="award-icon">*</div>
                        <div class="award-text">
                            <strong>Best Crypto Broker</strong>
                            <small>Forex Expo Taiwan 2022</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="platform-image">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=500" alt="Trading Platform">
            </div>
        </div>
    </div>
</section>

<section class="pricing-section" id="pricing">
    <div class="container">
        <div class="section-header">
            <h2>Our Roadmap For Profitability</h2>
            <p>You can increase your Loyalty tier and earn more daily interest by trading more crypto assets.</p>
        </div>
        <div class="pricing-grid">
            <div class="pricing-card animate-on-scroll">
                <div class="pricing-header">
                    <h3>Starter Plan</h3>
                    <div class="pricing-range">$300 - $1,500</div>
                </div>
                <ul class="pricing-features">
                    <li><span class="check">&#10003;</span> Up to 7%</li>
                    <li><span class="check">&#10003;</span> Trading Interest on crypto</li>
                    <li><span class="check">&#10003;</span> Ref Commission: $0</li>
                    <li><span class="check">&#10003;</span> Online Support: 24/7</li>
                    <li><span class="check">&#10003;</span> Withdrawal: 24hrs</li>
                </ul>
                <a href="register.php" class="btn btn-outline">Get Started</a>
            </div>
            <div class="pricing-card animate-on-scroll">
                <div class="pricing-header">
                    <h3>Basic Plan</h3>
                    <div class="pricing-range">$3,000 - $5,000</div>
                </div>
                <ul class="pricing-features">
                    <li><span class="check">&#10003;</span> Up to 13%</li>
                    <li><span class="check">&#10003;</span> Trading Interest on crypto</li>
                    <li><span class="check">&#10003;</span> Ref Commission: $0</li>
                    <li><span class="check">&#10003;</span> Online Support: 24/7</li>
                    <li><span class="check">&#10003;</span> Withdrawal: 24hrs</li>
                </ul>
                <a href="register.php" class="btn btn-outline">Get Started</a>
            </div>
            <div class="pricing-card featured animate-on-scroll">
                <div class="pricing-badge">Popular</div>
                <div class="pricing-header">
                    <h3>Premium Plan</h3>
                    <div class="pricing-range">$5,000 - $100,000</div>
                </div>
                <ul class="pricing-features">
                    <li><span class="check">&#10003;</span> Up to 35%</li>
                    <li><span class="check">&#10003;</span> Trading Interest on crypto</li>
                    <li><span class="check">&#10003;</span> Ref Commission: $0</li>
                    <li><span class="check">&#10003;</span> Online Support: 24/7</li>
                    <li><span class="check">&#10003;</span> Withdrawal: 24hrs</li>
                </ul>
                <a href="register.php" class="btn btn-primary">Get Started</a>
            </div>
            <div class="pricing-card animate-on-scroll">
                <div class="pricing-header">
                    <h3>Elite Plan</h3>
                    <div class="pricing-range">$10,000 - $1,000,000</div>
                </div>
                <ul class="pricing-features">
                    <li><span class="check">&#10003;</span> Up to 55%</li>
                    <li><span class="check">&#10003;</span> Trading Interest on crypto</li>
                    <li><span class="check">&#10003;</span> Ref Commission: $0</li>
                    <li><span class="check">&#10003;</span> Online Support: 24/7</li>
                    <li><span class="check">&#10003;</span> Withdrawal: 24hrs</li>
                </ul>
                <a href="register.php" class="btn btn-outline">Get Started</a>
            </div>
        </div>
    </div>
</section>

<section class="faq-section" id="faq">
    <div class="container">
        <div class="section-header">
            <h2>Some of the things you may want to know</h2>
            <p>We answered questions so you don't have to ask.</p>
        </div>
        <div class="faq-list">
            <div class="faq-item">
                <div class="faq-question">
                    <span>Is Trade Flow Globalex a licensed broker?</span>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>Yes, Trade Flow Globalex is a trusted broker, adhering to regulatory standards to ensure the safety and security of clients' investments.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>What services does Trade Flow Globalex offer?</span>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>Trade Flow Globalex offers a range of services including forex trading, digital asset management, investment advisory, portfolio management, and market analysis.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>How does Trade Flow Globalex ensure the security of my investments?</span>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>Trade Flow Globalex employs advanced security measures, such as encryption, secure payment methods, and segregated client accounts, to safeguard your investments and personal information.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>Does Trade Flow Globalex provide customer support?</span>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    <p>Yes, Trade Flow Globalex offers award-winning customer support available through multiple channels, including phone, email, and live chat, to assist with any inquiries or issues.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Start investing today.</h2>
        <a href="register.php" class="btn btn-primary btn-lg">Open Account</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
