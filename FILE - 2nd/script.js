// Mobile Navigation Toggle with Cool Animations
const navToggle = document.getElementById('nav-toggle');
const navMenu = document.getElementById('nav-menu');
const navbar = document.querySelector('.navbar');

// Enhanced hamburger menu toggle with animations
navToggle.addEventListener('click', () => {
    navMenu.classList.toggle('active');
    navToggle.classList.toggle('active');
    
    // Add body scroll lock when menu is open
    if (navMenu.classList.contains('active')) {
        document.body.style.overflow = 'hidden';
        // Add blur effect to background
        document.querySelector('.hero').style.filter = 'blur(3px)';
        document.querySelector('.services').style.filter = 'blur(3px)';
        document.querySelector('.about-preview').style.filter = 'blur(3px)';
        document.querySelector('.contact').style.filter = 'blur(3px)';
        document.querySelector('.footer').style.filter = 'blur(3px)';
    } else {
        document.body.style.overflow = 'auto';
        // Remove blur effect
        document.querySelector('.hero').style.filter = 'none';
        document.querySelector('.services').style.filter = 'none';
        document.querySelector('.about-preview').style.filter = 'none';
        document.querySelector('.contact').style.filter = 'none';
        document.querySelector('.footer').style.filter = 'none';
    }
});

// Close mobile menu when clicking on a link with animation
document.querySelectorAll('.nav-link').forEach((link, index) => {
    link.addEventListener('click', () => {
        // Only close menu, don't prevent navigation
        if (navMenu.classList.contains('active')) {
            setTimeout(() => {
                navMenu.classList.remove('active');
                navToggle.classList.remove('active');
                document.body.style.overflow = 'auto';
                // Remove blur effect
                document.querySelector('.hero').style.filter = 'none';
                document.querySelector('.services').style.filter = 'none';
                document.querySelector('.about-preview').style.filter = 'none';
                document.querySelector('.contact').style.filter = 'none';
                document.querySelector('.footer').style.filter = 'none';
            }, index * 100);
        }
    });
});

// Close menu when clicking outside
document.addEventListener('click', (e) => {
    if (!navbar.contains(e.target) && navMenu.classList.contains('active')) {
        navMenu.classList.remove('active');
        navToggle.classList.remove('active');
        document.body.style.overflow = 'auto';
        // Remove blur effect
        document.querySelector('.hero').style.filter = 'none';
        document.querySelector('.services').style.filter = 'none';
        document.querySelector('.about-preview').style.filter = 'none';
        document.querySelector('.contact').style.filter = 'none';
        document.querySelector('.footer').style.filter = 'none';
    }
});

// Smooth scrolling for internal page sections only
function scrollToSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
        section.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// REMOVE OR COMMENT OUT THESE LINES (67-72):
// document.querySelectorAll('.nav-link').forEach(link => {
//     link.addEventListener('click', (e) => {
//         e.preventDefault();
//         const targetId = link.getAttribute('href').substring(1);
//         scrollToSection(targetId);
//     });
// });

// Navbar background change on scroll
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 100) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.boxShadow = 'none';
    }
});

// Animated counter for statistics
function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);
    
    const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(start);
        }
    }, 16);
}

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.5,
    rootMargin: '0px 0px -100px 0px'
};

// COMMENT OUT OR REMOVE THIS SECTION
/*
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Remove all animation code here
        }
    });
}, observerOptions);

// Remove element observation
// document.querySelectorAll('.stats, .service-card').forEach(el => {
//     observer.observe(el);
// });
*/

// Contact form handling
const contactForm = document.getElementById('contact-form');
contactForm.addEventListener('submit', (e) => {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(contactForm);
    const name = formData.get('name');
    const email = formData.get('email');
    const message = formData.get('message');
    
    // Simple validation
    if (!name || !email || !message) {
        alert('Please fill in all fields.');
        return;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address.');
        return;
    }
    
    // Simulate form submission
    const submitBtn = contactForm.querySelector('.submit-btn');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Sending...';
    submitBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        alert('Thank you for your message! We\'ll get back to you soon.');
        contactForm.reset();
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    }, 2000);
});

// Add loading animation
window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.5s ease';
    
    setTimeout(() => {
        document.body.style.opacity = '1';
    }, 100);
});

// REMOVE THIS ENTIRE SECTION - Parallax effect for hero section
/*
// Restore the parallax scrolling effect
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const parallax = document.querySelector('.hero');
    const shapes = document.querySelectorAll('.shape');
    
    if (parallax) {
        parallax.style.transform = `translateY(${scrolled * 0.5}px)`;
    }
    
    shapes.forEach((shape, index) => {
        const speed = 0.2 + (index * 0.1);
        shape.style.transform = `translateY(${scrolled * speed}px)`;
    });
});

// Restore Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, observerOptions);

// Observe elements for animation
document.querySelectorAll('.stats, .service-card').forEach(el => {
    observer.observe(el);
});
*/


// Enhanced dropdown functionality for all menu items
document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        const dropdownToggle = dropdown.querySelector('.dropdown-toggle');
        
        if (dropdownToggle) {
            dropdownToggle.addEventListener('click', function(e) {
                // Only prevent default and toggle on mobile
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    
                    // Close other dropdowns
                    dropdowns.forEach(otherDropdown => {
                        if (otherDropdown !== dropdown) {
                            otherDropdown.classList.remove('active');
                        }
                    });
                    
                    // Toggle current dropdown
                    dropdown.classList.toggle('active');
                }
            });
        }
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            dropdowns.forEach(dropdown => {
                dropdown.classList.remove('active');
            });
        }
    });
    
    // Close dropdowns when window is resized to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            dropdowns.forEach(dropdown => {
                dropdown.classList.remove('active');
            });
        }
    });
    
    // Close mobile menu when dropdown item is clicked
    const dropdownLinks = document.querySelectorAll('.dropdown-content a');
    dropdownLinks.forEach(link => {
        link.addEventListener('click', function() {
            const navMenu = document.getElementById('nav-menu');
            const navToggle = document.getElementById('nav-toggle');
            
            if (navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
                navToggle.classList.remove('active');
                document.body.style.overflow = 'auto';
                
                // Remove blur effects
                const sections = ['.hero', '.services', '.about-preview', '.contact', '.footer'];
                sections.forEach(selector => {
                    const element = document.querySelector(selector);
                    if (element) {
                        element.style.filter = 'none';
                    }
                });
            }
        });
    });
});

// Scroll Animation
document.addEventListener('DOMContentLoaded', function() {
    // Elements to animate on scroll
    const sections = document.querySelectorAll('section');
    const serviceCards = document.querySelectorAll('.service-card');
    const testimonialCards = document.querySelectorAll('.testimonial-card');
    const missionVisionCards = document.querySelectorAll('.mission-card, .vision-card');
    const contactItems = document.querySelectorAll('.contact-item');
    const footerSections = document.querySelectorAll('.footer-section');
    
    // Add scroll-animate class to all elements that need animation
    sections.forEach(section => {
        section.classList.add('scroll-animate');
    });
    
    serviceCards.forEach((card, index) => {
        card.classList.add('scroll-animate', 'slide-up');
        card.classList.add(`delay-${(index + 1) * 100}`);
    });
    
    testimonialCards.forEach((card, index) => {
        card.classList.add('scroll-animate', 'slide-up');
        card.classList.add(`delay-${(index + 1) * 100}`);
    });
    
    missionVisionCards.forEach((card, index) => {
        card.classList.add('scroll-animate', index === 0 ? 'slide-right' : 'slide-left');
    });
    
    contactItems.forEach((item, index) => {
        item.classList.add('scroll-animate', 'fade-in');
        item.classList.add(`delay-${(index + 1) * 100}`);
    });
    
    footerSections.forEach((section, index) => {
        section.classList.add('scroll-animate', 'fade-in');
        section.classList.add(`delay-${(index + 1) * 100}`);
    });
    
    // Intersection Observer for scroll animations
    const scrollObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    scrollObserver.unobserve(entry.target); // Only animate once
                }
            });
        },
        {
            threshold: 0.15, // Trigger when at least 15% of the element is visible
            rootMargin: '0px 0px -50px 0px' // Adjust based on when you want the animation to trigger
        }
    );
    
    // Observe all elements with scroll-animate class
    document.querySelectorAll('.scroll-animate').forEach(element => {
        scrollObserver.observe(element);
    });
    
    // Special handling for hero section - make it visible immediately
    const heroSection = document.querySelector('#home');
    if (heroSection && heroSection.classList.contains('scroll-animate')) {
        setTimeout(() => {
            heroSection.classList.add('visible');
        }, 100);
    }
});