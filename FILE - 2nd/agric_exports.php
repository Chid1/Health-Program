<?php
$page_title = "Agric Exports - VERTINI";
$site_title = "VERTINI";
$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="VERTINI Agric Exports - Medicinal & Nutraceutical Agricultural Products">
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="img/Image.png" class="logo-img">
            </div>
            <div class="nav-menu" id="nav-menu">
                <div class="dropdown">
                    <a href="index.php" class="nav-link dropdown-toggle">Home</a>
                </div>
                <div class="dropdown">
                    <a href="about.php" class="nav-link dropdown-toggle">About</a>
                </div>
                <div class="dropdown">
                    <a href="agric_exports.php" class="nav-link dropdown-toggle">
                        Agric Exports
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="#medicinal-products">About</a>
                        <a href="#nutraceuticals">Services</a>
                        <a href="#organic-herbs">Contact</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="wth.php" class="nav-link dropdown-toggle">
                        Waste to Health
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="#recycling-programs">About</a>
                        <a href="#community-projects">Services</a>
                        <a href="#sustainable-products">Contact</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="vibes.php" class="nav-link dropdown-toggle">
                        Vibes Cuisine
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="#nigerian-cuisine">About</a>
                        <a href="#catering-services">Services</a>
                        <a href="#menu-planning">Contact</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="logistics.php" class="nav-link dropdown-toggle">
                        Logistics
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="#supply-chain">About</a>
                        <a href="#transportation">Services</a>
                        <a href="#warehousing">Contact</a>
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

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Agric Exports</h1>
                <p class="hero-subtitle">Medicinal • Nutraceutical • Organic • Quality</p>
                <p class="hero-description">
                    Bridging Africa's rich agricultural heritage with global markets through premium medicinal and nutraceutical products that promote health and wellness worldwide.
                </p>
                <div class="hero-buttons">
                    <a href="#services" class="cta-button primary">
                        <span>Our Products</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#contact" class="cta-button secondary">
                        <span>Get Quote</span>
                        <i class="fas fa-leaf"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section id="mission-vision" class="mission-vision">
        <div class="container">
            <div class="mission-vision-content">
                <div class="mission-card">
                    <div class="card-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>
                        To export premium African medicinal and nutraceutical products that meet international quality standards while supporting local farmers and preserving traditional knowledge.
                    </p>
                </div>
                <div class="vision-card">
                    <div class="card-icon">
                        <i class="fas fa-globe-africa"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>
                        To be the leading exporter of African medicinal plants and nutraceuticals, promoting global health while empowering African agricultural communities.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="container">
            <h2 class="section-title">Our Products & Services</h2>
            <p class="section-subtitle">
                Premium medicinal and nutraceutical products sourced from Africa's finest agricultural regions, processed to meet international standards.
            </p>
            <div class="services-grid">
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <h3>Medicinal Products</h3>
                    <p>Traditional African medicinal plants processed for modern therapeutic applications</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Nutraceuticals</h3>
                    <p>Functional foods and dietary supplements derived from African superfoods</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>Quality Assurance</h3>
                    <p>Rigorous testing and certification to meet international export standards</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3>Export Solutions</h3>
                    <p>End-to-end export services including documentation and logistics</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php 
    $business_area = 'agric_exports';
    include 'investor-section.php'; 
    ?>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-subtitle">
                Ready to explore our premium agricultural exports? Contact us for product catalogs, pricing, and partnership opportunities.
            </p>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>exports@vertini.com</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+1 (555) 123-4567</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Export Drive, Trade City, TC 12345</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Mon - Fri: 8:00 AM - 6:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="img/Image.png" class="footer-logo-img">
                        <span class="footer-logo-text">VERTINI</span>
                    </div>
                    <p>Leading the way in sustainable agricultural exports, connecting Africa's medicinal heritage with global markets.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Services</h4>
                    <ul>
                        <li><a href="#">Agric Exports</a></li>
                        <li><a href="wth.php">Waste to Health</a></li>
                        <li><a href="vibes.php">Vibes Cuisine</a></li>
                        <li><a href="logistics.php">Logistics</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">News</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo $current_year; ?> VERTINI. All rights reserved. Designed with sustainability in mind.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>