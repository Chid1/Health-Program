<?php
$page_title = "Vibes Cuisine - VERTINI";
$site_title = "VERTINI";
$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="VERTINI Vibes Cuisine - Nigerian Culinary Heritage meets French Market">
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
                <a href="index.php">
                    <img src="img/Image.png" class="logo-img">
                </a>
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
                <h1 class="hero-title">Vibes Cuisine</h1>
                <p class="hero-subtitle">Nigerian Heritage • French Elegance • Culinary Excellence • Cultural Bridge</p>
                <p class="hero-description">
                    Bridging the gap between vibrant Nigerian culinary heritage and the discerning palate of the French market through authentic flavors and modern presentation.
                </p>
                <div class="hero-buttons">
                    <a href="#services" class="cta-button primary">
                        <span>Our Menu</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#contact" class="cta-button secondary">
                        <span>Book Catering</span>
                        <i class="fas fa-utensils"></i>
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
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>
                        To celebrate and share the rich culinary traditions of Nigeria with the French market, creating cultural bridges through authentic and innovative cuisine.
                    </p>
                </div>
                <div class="vision-card">
                    <div class="card-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>
                        To become the premier Nigerian cuisine brand in France, known for authenticity, quality, and cultural celebration through food.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="container">
            <h2 class="section-title">Our Culinary Services</h2>
            <p class="section-subtitle">
                Authentic Nigerian cuisine crafted with traditional recipes and modern techniques, bringing the vibrant flavors of Nigeria to France.
            </p>
            <div class="services-grid">
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Nigerian Cuisine</h3>
                    <p>Authentic traditional dishes prepared with imported Nigerian ingredients and spices</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    <h3>Catering Services</h3>
                    <p>Professional catering for events, corporate functions, and special occasions</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>Menu Planning</h3>
                    <p>Custom menu development for restaurants and food service establishments</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Culinary Training</h3>
                    <p>Workshops and training sessions on Nigerian cooking techniques and recipes</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php 
    $business_area = 'vibes_cuisine';
    include 'investor-section.php'; 
    ?>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Taste the Difference</h2>
            <p class="section-subtitle">
                Ready to experience authentic Nigerian cuisine? Contact us for catering services, menu consultations, or culinary experiences.
            </p>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>cuisine@vertini.com</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+33 1 23 45 67 89</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Rue de la Cuisine, Paris, France 75001</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Tue - Sat: 11:00 AM - 10:00 PM</span>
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
                    <p>Celebrating Nigerian culinary heritage through authentic cuisine and cultural exchange in the heart of France.</p>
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
                        <li><a href="wth.php">Waste to Health</a></li>
                        <li><a href="#">Vibes Cuisine</a></li>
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