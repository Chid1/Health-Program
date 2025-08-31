<?php
// VERTINI Company configuration
$site_title = "VERTINI";
$site_description = "VERTINI - Sustainable Solutions for a Better Tomorrow";
$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_title; ?> - Sustainable Solutions</title>
    <meta name="description" content="<?php echo $site_description; ?>">
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="img/Image.png" class="logo-img">
                <!-- <span class="logo-text"><?php echo $site_title; ?></span> -->
            </div>
            <div class="nav-menu" id="nav-menu">
                <!-- Home Dropdown -->
                <div class="dropdown">
                    <a href="#home" class="nav-link dropdown-toggle">
                        Home
                        <!-- <i class="fas fa-chevron-down"></i> -->
                    </a>
                    <!-- <div class="dropdown-content">
                        <a href="#home">Homepage</a>
                        <a href="#mission-vision">Mission & Vision</a>
                        <a href="#services">Our Services</a>
                        <a href="#testimonials">Testimonials</a>
                        <a href="#contact">Contact Us</a>
                    </div> -->
                </div>
                
                <!-- About Dropdown -->
                <div class="dropdown">
                    <a href="about.php" class="nav-link dropdown-toggle">
                        About
                        <!-- <i class="fas fa-chevron-down"></i> -->
                    </a>
                    <!-- <div class="dropdown-content">
                        <a href="about.php">About Us</a>
                        <a href="about.php#company-history">Company History</a>
                        <a href="about.php#our-team">Our Team</a>
                        <a href="about.php#values">Our Values</a>
                        <a href="about.php#sustainability">Sustainability</a>
                    </div> -->
                </div>
                
                <!-- Agric Exports Dropdown (keep existing) -->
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
                
                <!-- Waste to Health Dropdown -->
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
                
                <!-- Vibes Cuisine Dropdown -->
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
                
                <!-- Logistics Dropdown -->
                <div class="dropdown">
                    <a href="logistics.php" class="nav-link dropdown-toggle">

                        Logistics
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="#supply-chain">About</a>
                        <a href="#transportation">Services</a>
                        <a href="#warehousing">Contact</a>
                        <!-- <a href="#distribution">Distribution</a>
                        <a href="#tracking">Order Tracking</a> -->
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
                
               
                <p class="hero-subtitle">Sustainability • Growth • Legacy • Culture</p>
                <p class="hero-description">
                    We are an integrated sustainable enterprise that bridges the agricultural innovation, green logistics, and circular economy projects between Africa and Europe
                </p>
                <div class="hero-buttons">
                    <a href="#services" class="cta-button primary">
                        <span>Explore Services</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#contact" class="cta-button secondary">
                        <span>Get Started</span>
                        <i class="fas fa-play"></i>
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
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Mission Statement</h3>
                    <p>
                        To promote sustainable African wealth by connecting the continent's agricultural 
                        heritage, cuisines and Eco-innovations with the global market through green 
                        logistics and unique circular production.
                    </p>
                </div>
                <div class="vision-card">
                    <div class="card-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Vision Statement</h3>
                    <p>
                        To be the leading bridge between Africa's rich agricultural heritage and global 
                        markets, fostering sustainable development and economic empowerment across the continent.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">
                Comprehensive solutions designed to meet your unique needs 
                while maintaining our commitment to sustainability and excellence.
            </p>
            <div class="services-grid">
               <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fa-solid fa-tractor"></i>
                    </div>
                    <h3>Agric Exports</h3>
                    <p>Focus on Medicinal & Nutraceutical Agricultural Products</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <h3>Waste to Wealth</h3>
                    <p>Focus on Sustainable Product Development & Community Empowerment</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Vibes Cuisine</h3>
                    <p>Focus on bridging the gap between the vibrant Nigerian culinary heritage and the discerning palate of the French Market</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                
                 <div class="service-card loading">
                    <div class="service-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Logistics Solutions</h3>
                    <p>Focus on Supply Chain & Agro-logistics Management</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">
                Don't just take our word for it. Here's what our valued clients 
                have to say about their experience working with VERTINI.
            </p>
            <div class="testimonials-grid">
                <div class="testimonial-card loading">
                    <p class="testimonial-quote">
                        "VERTINI transformed our supply chain operations with their innovative 
                        logistics solutions. Their commitment to sustainability aligns perfectly 
                        with our company values."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">JD</div>
                        <div class="author-info">
                            <h4>John Doe</h4>
                            <p>CEO, GreenTech Industries</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card loading">
                    <p class="testimonial-quote">
                        "The waste-to-wealth program exceeded our expectations. We've not only 
                        reduced our environmental footprint but also created new revenue streams."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">SM</div>
                        <div class="author-info">
                            <h4>Sarah Miller</h4>
                            <p>Operations Director, EcoManufacturing</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card loading">
                    <p class="testimonial-quote">
                        "VERTINI's culinary services brought our corporate events to the next level. 
                        The quality and presentation were absolutely outstanding."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">RJ</div>
                        <div class="author-info">
                            <h4>Robert Johnson</h4>
                            <p>Event Manager, Corporate Solutions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-subtitle">
                Ready to start your sustainable journey? We'd love to hear from you 
                and discuss how we can help achieve your goals.
            </p>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>info@vertini.com</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+1 (555) 123-4567</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Sustainability Drive, Green City, GC 12345</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Mon - Fri: 9:00 AM - 6:00 PM</span>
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
                    <p>Leading the way in sustainable solutions, innovative logistics, and culinary excellence. Building a better tomorrow, today.</p>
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
                        <li><a href="#">Waste to Wealth</a></li>
                        <li><a href="#">Vibes Cuisine</a></li>
                        <li><a href="#">Logistics</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="#about">About Us</a></li>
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