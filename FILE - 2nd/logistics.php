<?php
$page_title = "Logistics Solutions - VERTINI";
$site_title = "VERTINI";
$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="VERTINI Logistics - Advanced Supply Chain & Agro-logistics Management Solutions">
    <meta name="keywords" content="logistics, supply chain, agricultural exports, transportation, warehousing">
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php">
                    <img src="img/Image.png" class="logo-img">
                </a>
            </div>
            <div class="nav-menu" id="nav-menu">
                <div class="dropdown">
                    <a href="index.php" class="nav-link dropdown-toggle">
                        Home
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="index.php#home">Homepage</a>
                        <a href="index.php#mission-vision">Mission & Vision</a>
                        <a href="index.php#services">Our Services</a>
                        <a href="index.php#contact">Contact Us</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="about.php" class="nav-link dropdown-toggle">
                        About
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="about.php">About Us</a>
                        <a href="about.php#company-history">Company History</a>
                        <a href="about.php#our-team">Our Team</a>
                        <a href="about.php#sustainability">Sustainability</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="agric_exports.php" class="nav-link dropdown-toggle">
                        Agric Exports
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="agric_exports.php">About Exports</a>
                        <a href="agric_exports.php#services">Export Services</a>
                        <a href="agric_exports.php#contact">Export Contact</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="wth.php" class="nav-link dropdown-toggle">
                        Waste to Health
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="wth.php">About Program</a>
                        <a href="wth.php#services">Health Services</a>
                        <a href="wth.php#contact">Program Contact</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="vibes.php" class="nav-link dropdown-toggle">
                        Vibes Cuisine
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="vibes.php">About Cuisine</a>
                        <a href="vibes.php#services">Catering Services</a>
                        <a href="vibes.php#contact">Cuisine Contact</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="logistics.php" class="nav-link dropdown-toggle active">
                        Logistics
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="#logistics-about">About Logistics</a>
                        <a href="#logistics-services">Logistics Services</a>
                        <a href="#logistics-contact">Logistics Contact</a>
                    </div>
                </div>
            </div>
            <div class="nav-toggle" id="nav-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Modern Logistics Hero Section -->
    <section id="logistics-hero" class="logistics-hero">
        <div class="container">
            <div class="logistics-hero-content">
                <div class="hero-badge">
                    <i class="fas fa-shipping-fast"></i>
                    <span>Global Logistics Leader</span>
                </div>
                <h1 class="logistics-hero-title">Smart Logistics Solutions</h1>
                <p class="logistics-hero-subtitle">Connecting Africa to Global Markets</p>
                <p class="logistics-hero-description">
                    Advanced supply chain management and logistics solutions designed specifically for agricultural exports. 
                    We ensure your products reach global markets efficiently, safely, and sustainably.
                </p>
                <div class="logistics-stats">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Shipments Monthly</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">25+</div>
                        <div class="stat-label">Countries Served</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">99.8%</div>
                        <div class="stat-label">On-Time Delivery</div>
                    </div>
                </div>
                <div class="logistics-hero-buttons">
                    <a href="#logistics-services" class="cta-button primary">
                        <span>Explore Services</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#logistics-contact" class="cta-button secondary">
                        <span>Get Quote</span>
                        <i class="fas fa-calculator"></i>
                    </a>
                </div>
            </div>
            <div class="logistics-hero-visual">
                <div class="logistics-network">
                    <div class="network-node main-hub">
                        <i class="fas fa-warehouse"></i>
                        <span>Main Hub</span>
                    </div>
                    <div class="network-node regional-hub">
                        <i class="fas fa-truck"></i>
                        <span>Regional</span>
                    </div>
                    <div class="network-node port-hub">
                        <i class="fas fa-ship"></i>
                        <span>Port</span>
                    </div>
                    <div class="network-node air-hub">
                        <i class="fas fa-plane"></i>
                        <span>Air Cargo</span>
                    </div>
                    <div class="network-connections"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Logistics Services Section -->
    <section id="logistics-services" class="logistics-services">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Comprehensive Logistics Services</h2>
                <p class="section-subtitle">
                    End-to-end logistics solutions tailored for agricultural exports and international trade
                </p>
            </div>
            <div class="logistics-services-grid">
                <div class="logistics-service-card featured">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-route"></i>
                        </div>
                        <h3>Supply Chain Management</h3>
                        <span class="service-badge">Most Popular</span>
                    </div>
                    <p>Complete supply chain optimization from farm to market with real-time tracking and quality assurance.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Real-time tracking</li>
                        <li><i class="fas fa-check"></i> Quality monitoring</li>
                        <li><i class="fas fa-check"></i> Risk management</li>
                        <li><i class="fas fa-check"></i> Cost optimization</li>
                    </ul>
                    
                </div>

                <div class="logistics-service-card">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-truck-moving"></i>
                        </div>
                        <h3>Transportation Services</h3>
                    </div>
                    <p>Specialized transportation with climate control for agricultural products and perishables.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Temperature control</li>
                        <li><i class="fas fa-check"></i> GPS tracking</li>
                        <li><i class="fas fa-check"></i> Insurance coverage</li>
                        <li><i class="fas fa-check"></i> Express delivery</li>
                    </ul>
                    
                </div>

                <div class="logistics-service-card">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-warehouse"></i>
                        </div>
                        <h3>Warehousing Solutions</h3>
                    </div>
                    <p>Climate-controlled storage facilities with advanced inventory management systems.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Climate control</li>
                        <li><i class="fas fa-check"></i> Security systems</li>
                        <li><i class="fas fa-check"></i> Inventory management</li>
                        <li><i class="fas fa-check"></i> Quick dispatch</li>
                    </ul>
                    
                </div>

                <div class="logistics-service-card">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h3>Documentation & Compliance</h3>
                    </div>
                    <p>Complete handling of export documentation and international trade compliance.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Export documentation</li>
                        <li><i class="fas fa-check"></i> Customs clearance</li>
                        <li><i class="fas fa-check"></i> Compliance management</li>
                        <li><i class="fas fa-check"></i> Digital processing</li>
                    </ul>
                   
                </div>
            </div>
        </div>
    </section>

    <!-- Logistics Technology Section -->
    <section class="logistics-technology">
        <div class="container">
            <div class="technology-content">
                <div class="technology-info">
                    <h2>Advanced Logistics Technology</h2>
                    <p>Powered by cutting-edge technology for maximum efficiency and transparency in your supply chain operations.</p>
                    <div class="tech-features">
                        <div class="tech-feature">
                            <i class="fas fa-satellite"></i>
                            <div>
                                <h4>Real-Time Tracking</h4>
                                <p>GPS and IoT sensors for complete shipment visibility</p>
                            </div>
                        </div>
                        <div class="tech-feature">
                            <i class="fas fa-brain"></i>
                            <div>
                                <h4>AI-Powered Analytics</h4>
                                <p>Predictive analytics for route optimization and demand forecasting</p>
                            </div>
                        </div>
                        <div class="tech-feature">
                            <i class="fas fa-mobile-alt"></i>
                            <div>
                                <h4>Mobile Dashboard</h4>
                                <p>Access your logistics data anywhere, anytime</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="technology-visual">
                    <div class="dashboard-mockup">
                        <div class="dashboard-header">
                            <div class="dashboard-title">Logistics Dashboard</div>
                            <div class="dashboard-status online">● Online</div>
                        </div>
                        <div class="dashboard-metrics">
                            <div class="metric">
                                <span class="metric-value">24</span>
                                <span class="metric-label">Active Shipments</span>
                            </div>
                            <div class="metric">
                                <span class="metric-value">98.5%</span>
                                <span class="metric-label">Delivery Rate</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php 
    $business_area = 'logistics';
    include 'investor-section.php'; 
    ?>

    <!-- Contact Section -->
    <section id="logistics-contact" class="logistics-contact">
        <div class="container">
            <h2 class="section-title">Ready to Optimize Your Supply Chain?</h2>
            <p class="section-subtitle">
                Get in touch with our logistics experts for customized solutions and competitive rates.
            </p>
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email Us</h4>
                            <span>logistics@vertini.com</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Call Us</h4>
                            <span>+1 (555) 123-4567</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Visit Us</h4>
                            <span>123 Logistics Hub, Port City</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>24/7 Operations</h4>
                            <span>Always available for urgent shipments</span>
                        </div>
                    </div>
                </div>
                <div class="quote-form">
                    <h3>Get Instant Quote</h3>
                    <form class="logistics-form">
                        <div class="form-row">
                            <input type="text" placeholder="Your Name" required>
                            <input type="email" placeholder="Email Address" required>
                        </div>
                        <div class="form-row">
                            <select required>
                                <option value="">Service Type</option>
                                <option value="supply-chain">Supply Chain Management</option>
                                <option value="transportation">Transportation</option>
                                <option value="warehousing">Warehousing</option>
                                <option value="documentation">Documentation</option>
                            </select>
                            <input type="text" placeholder="Destination Country" required>
                        </div>
                        <textarea placeholder="Describe your logistics needs..." rows="4" required></textarea>
                        <button type="submit" class="submit-btn">
                            <span>Get Quote</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <script src="script.js"></script>
</body>
</html>