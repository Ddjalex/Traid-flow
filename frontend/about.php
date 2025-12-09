<?php
require_once '../backend/config.php';
$page_title = 'About Us';
require_once 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>About Us</h1>
        <p>Learn more about Trade Flow Globalex and our mission</p>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h2>Who We Are</h2>
                <p>Trade Flow Globalex is a leading global broker providing access to forex, cryptocurrencies, commodities, and stock markets. With over 480,000 traders worldwide, we have established ourselves as a trusted partner for both beginners and experienced traders.</p>
                
                <p>Founded with a vision to democratize trading, we offer cutting-edge technology, competitive spreads, and exceptional customer support to help our clients succeed in the financial markets.</p>
                
                <h3>Our Mission</h3>
                <p>To provide traders with the tools, resources, and support they need to achieve their financial goals through transparent and secure trading services.</p>
                
                <h3>Our Values</h3>
                <ul class="values-list">
                    <li><strong>Transparency:</strong> Clear pricing with no hidden fees</li>
                    <li><strong>Security:</strong> Advanced encryption and segregated accounts</li>
                    <li><strong>Innovation:</strong> Cutting-edge trading technology</li>
                    <li><strong>Support:</strong> 24/7 customer service excellence</li>
                </ul>
            </div>
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600" alt="Trading Office">
            </div>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">480K+</div>
                <div class="stat-label">Active Traders</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">$2B+</div>
                <div class="stat-label">Daily Volume</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">50+</div>
                <div class="stat-label">Countries Served</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">2100+</div>
                <div class="stat-label">Trading Instruments</div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
