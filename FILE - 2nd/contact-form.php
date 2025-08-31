<?php
// Contact form component for all business aspects
?>
<div class="universal-contact-form">
    <div class="contact-grid">
        <div class="contact-info">
            <h3>Get In Touch</h3>
            <p>Ready to explore opportunities? Contact our team for personalized solutions.</p>
            
            <div class="contact-methods">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email Us</h4>
                        <span>info@vertini.com</span>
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
                        <span>123 Business Hub, Innovation City</span>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Business Hours</h4>
                        <span>Mon - Fri: 9:00 AM - 6:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="inquiry-form">
            <h3>Send Your Inquiry</h3>
            <form class="contact-form" action="process-inquiry.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Full Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Phone Number" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="company" placeholder="Company Name">
                    </div>
                </div>
                
                <div class="form-group">
                    <select name="business_area" required>
                        <option value="">Select Business Area</option>
                        <option value="logistics">Logistics Solutions</option>
                        <option value="agric_exports">Agricultural Exports</option>
                        <option value="waste_to_health">Waste to Health</option>
                        <option value="vibes_cuisine">Vibes Cuisine</option>
                        <option value="general">General Inquiry</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <select name="inquiry_type" required>
                        <option value="">Type of Inquiry</option>
                        <option value="service">Service Request</option>
                        <option value="partnership">Partnership Opportunity</option>
                        <option value="investment">Investment Interest</option>
                        <option value="consultation">Consultation</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <textarea name="message" placeholder="Describe your needs or inquiry in detail..." rows="5" required></textarea>
                </div>
                
                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="newsletter" value="yes">
                        <span class="checkmark"></span>
                        Subscribe to our newsletter for updates and opportunities
                    </label>
                </div>
                
                <button type="submit" class="submit-btn">
                    <span>Send Inquiry</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>