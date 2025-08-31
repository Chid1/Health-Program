<?php
$page_title = "About VERTINI";
$site_title = "VERTINI";
$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo $site_title; ?></title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
</head>
<body>
    <!-- Animated Background Elements -->
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="img/Image.png" class="logo-img">
                <!-- <span class="logo-text"><?php echo $site_title; ?></span> -->
            </div>
            <div class="nav-menu" id="nav-menu">
                <a href="index.php" class="nav-link">Home</a>
                <a href="about.php" class="nav-link">About</a>
                <a href="agric_exports.php" class="nav-link">Agric Exports</a>

                <a href="logistics.php" class="nav-link">Logistics</a>
                <a href="wth.php" class="nav-link">Waste to Health</a>
                <a href="vibes.php" class="nav-link">Vibes Cuisine</a>
            </div>
            <div class="nav-toggle" id="nav-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Parallax -->
    <section class="about-hero">
        <div class="hero-background">
            <div class="gradient-overlay"></div>
            <div class="particle-system"></div>
        </div>
        <div class="container">
            <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
                <h1 class="hero-title">
                    <span class="title-line" data-aos="fade-right" data-aos-delay="200">About</span>
                    <span class="title-line gradient-text" data-aos="fade-left" data-aos-delay="400">VERTINI</span>
                </h1>
                <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="600">
                    Leading innovation across logistics, sustainability, and culinary excellence
                </p>
                <div class="scroll-indicator" data-aos="fade-up" data-aos-delay="800">
                    <div class="scroll-arrow">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="stat-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stat-number" data-count="50">0</div>
                    <div class="stat-label">Projects Completed</div>
                </div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number" data-count="100">0</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="stat-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <div class="stat-number" data-count="25">0</div>
                    <div class="stat-label">Sustainable Solutions</div>
                </div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="400">
                    <div class="stat-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="stat-number" data-count="15">0</div>
                    <div class="stat-label">Countries Served</div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Content with Advanced Animations -->
    <section class="about-detailed">
        <div class="container">
            <div class="about-grid">
                <div class="about-text" data-aos="fade-right" data-aos-duration="1000">
                    <div class="section-badge" data-aos="fade-up" data-aos-delay="100">
                        <i class="fas fa-star"></i>
                        <span>Our Story</span>
                    </div>
                    <h2 class="section-title" data-aos="fade-up" data-aos-delay="200">
                        Building Tomorrow's
                        <span  style="color: #00FF00;">Sustainable Future</span>
                    </h2>
                    <p class="story-text" data-aos="fade-up" data-aos-delay="300">
                        VERTINI was founded with a vision to create sustainable solutions across multiple industries. 
                        Our journey began with a simple belief: that business success and environmental responsibility 
                        can go hand in hand.
                    </p>
                    
                    <div class="mission-vision-cards">
                        <div class="mv-card" data-aos="slide-up" data-aos-delay="400">
                            <div class="mv-icon">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <h3>Our Mission</h3>
                            <p>To provide innovative, sustainable solutions in logistics, waste management, and culinary services while maintaining the highest standards of quality and environmental stewardship.</p>
                        </div>
                        
                        <div class="mv-card" data-aos="slide-up" data-aos-delay="500">
                            <div class="mv-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <h3>Our Vision</h3>
                            <p>To be the leading force in sustainable business practices, transforming industries through innovation and environmental consciousness.</p>
                        </div>
                    </div>
                </div>
                
                <div class="about-visual" data-aos="fade-left" data-aos-duration="1000">
                    <div class="visual-container">
                        <div class="floating-card card-1" data-aos="float" data-aos-delay="600">
                            <i class="fas fa-leaf"></i>
                            <span>Sustainability</span>
                        </div>
                        <div class="floating-card card-2" data-aos="float" data-aos-delay="700">
                            <i class="fas fa-lightbulb"></i>
                            <span>Innovation</span>
                        </div>
                        <div class="floating-card card-3" data-aos="float" data-aos-delay="800">
                            <i class="fas fa-handshake"></i>
                            <span>Integrity</span>
                        </div>
                        <div class="central-logo">
                            <div class="logo-circle">
                                <i class="fas fa-seedling"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section with Interactive Cards -->
    <section class="values-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">
                    Our Core <span  style="color: #00FF00;">Values</span>
                </h2>
                <p class="section-subtitle">
                    The principles that guide everything we do
                </p>
            </div>
            
            <div class="values-grid">
                <div class="value-card" data-aos="flip-left" data-aos-delay="100">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4>Sustainability</h4>
                    <p>Environmental responsibility in everything we do</p>
                    <div class="card-glow"></div>
                </div>
                
                <div class="value-card" data-aos="flip-left" data-aos-delay="200">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>Cutting-edge solutions for modern challenges</p>
                    <div class="card-glow"></div>
                </div>
                
                <div class="value-card" data-aos="flip-left" data-aos-delay="300">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Integrity</h4>
                    <p>Honest, transparent business practices</p>
                    <div class="card-glow"></div>
                </div>
                
                <div class="value-card" data-aos="flip-left" data-aos-delay="400">
                    <div class="value-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Excellence</h4>
                    <p>Uncompromising quality in all our services</p>
                    <div class="card-glow"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in" data-aos-duration="1000">
                <h2>Ready to Transform Your Business?</h2>
                <p>Join us in creating a sustainable future through innovative solutions</p>
                <a href="index.php#contact" class="cta-button">
                    <span>Get Started Today</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <?php 
    $business_area = 'general';
    include 'investor-section.php'; 
    ?>

    <!-- Contact Section -->
    <?php include 'footer.php'; ?>
    
    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="script.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            easing: 'ease-in-out',
            once: true,
            mirror: false
        });

        // Animated Counter
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-count'));
                const increment = target / 100;
                let current = 0;
                
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    counter.textContent = Math.floor(current) + '+';
                }, 20);
            });
        }

        // Trigger counter animation when stats section is visible
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    statsObserver.unobserve(entry.target);
                }
            });
        });

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }

        // Parallax effect for floating shapes
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const shapes = document.querySelectorAll('.shape');
            
            shapes.forEach((shape, index) => {
                const speed = 0.1 + (index * 0.05);
                shape.style.transform = `translateY(${scrolled * speed}px) rotate(${scrolled * 0.1}deg)`;
            });
        });

        // Smooth scroll for scroll indicator
        document.querySelector('.scroll-indicator').addEventListener('click', () => {
            document.querySelector('.stats-section').scrollIntoView({
                behavior: 'smooth'
            });
        });
    </script>
</body>
</html>