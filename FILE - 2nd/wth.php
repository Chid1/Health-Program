<?php
$page_title = "Waste to Health - VERTINI";
$site_title = "VERTINI";
$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="VERTINI Waste to Health - Sustainable Product Development & Community Empowerment">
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
                <h1 class="hero-title">Waste to Health</h1>
                <p class="hero-subtitle">Circular Economy • Community Empowerment • Sustainability • Innovation</p>
                <p class="hero-description">
                    Transforming waste into valuable health products while empowering communities through sustainable development and circular economy initiatives.
                </p>
                <div class="hero-buttons">
                    <a href="#services" class="cta-button primary">
                        <span>Our Programs</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#contact" class="cta-button secondary">
                        <span>Join Initiative</span>
                        <i class="fas fa-recycle"></i>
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
                        <i class="fas fa-recycle"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>
                        To create sustainable health solutions by transforming waste materials into valuable products while empowering communities and protecting the environment.
                    </p>
                </div>
                <div class="vision-card">
                    <div class="card-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>
                        To build a circular economy where waste becomes a resource for health and wellness, creating sustainable livelihoods for communities across Africa.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="container">
            <h2 class="section-title">Our Programs & Services</h2>
            <p class="section-subtitle">
                Innovative waste-to-health initiatives that create value from waste while promoting community health and environmental sustainability.
            </p>
            <div class="services-grid">
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Organic Composting</h3>
                    <p>Converting organic waste into nutrient-rich compost for medicinal plant cultivation</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Community Programs</h3>
                    <p>Training and empowering local communities in sustainable waste management practices</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h3>Product Development</h3>
                    <p>Research and development of health products from recycled and upcycled materials</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Education & Training</h3>
                    <p>Capacity building programs on circular economy and sustainable health practices</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php 
    $business_area = 'waste_to_health';
    include 'investor-section.php'; 
    ?>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Get Involved</h2>
            <p class="section-subtitle">
                Join our waste-to-health initiatives and be part of the circular economy revolution. Together, we can create sustainable health solutions.
            </p>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>wastetohealth@vertini.com</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+1 (555) 123-4567</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Circular Drive, Green City, GC 12345</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Mon - Fri: 9:00 AM - 5:00 PM</span>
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
                    <p>Leading the way in circular economy solutions, transforming waste into health while empowering communities.</p>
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
                        <li><a href="agric_exports.php">Agric Exports</a></li>
                        <li><a href="#">Waste to Health</a></li>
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