<?php
/**
 * Contact Page Content
 * 
 * This file contains the main content section for the contact page,
 * displaying company location and contact information.
 * 
 * @author PT. Global Teknologi Mandiri
 * @version 1.0
 */
?>

<!-- Main Content Section -->
<section class="content-section" role="main">
    <div class="container">
        
        <!-- Section Title -->
        <div class="section-title">
            <h2><?php echo htmlspecialchars($lang['contact_title'] ?? 'Company Location'); ?></h2>
            <p><?php echo htmlspecialchars($lang['contact_subtitle'] ?? 'Contact us for more information'); ?></p>
        </div>
        
        <!-- Contact Information Grid -->
        <div class="contact-container">
            
            <!-- Management Office Card -->
            <article class="contact-card" role="article">
                <div class="contact-icon" aria-hidden="true">
                    <i class="fas fa-building" aria-hidden="true"></i>
                </div>
                <div class="contact-info">
                    <h3 class="contact-title"><?php echo htmlspecialchars($lang['contact_management'] ?? 'Management Office'); ?></h3>
                    <address class="contact-address">
                        <p class="address-text">
                            Perkampungan Industri Kecil (PIK)<br>
                            Jl. Penggilingan Raya Blok F No.15
                        </p>
                    </address>
                </div>
            </article>
            
            <!-- Operation Office Card -->
            <article class="contact-card" role="article">
                <div class="contact-icon" aria-hidden="true">
                    <i class="fas fa-briefcase" aria-hidden="true"></i>
                </div>
                <div class="contact-info">
                    <h3 class="contact-title"><?php echo htmlspecialchars($lang['contact_operation'] ?? 'Operation Office'); ?></h3>
                    <address class="contact-address">
                        <p class="address-text">
                            Perkampungan Industri Kecil (PIK)<br>
                            Jl. Penggilingan Raya Blok F No.15 Jakarta Timur
                        </p>
                    </address>
                </div>
            </article>
            
            <!-- Contact Information Card -->
            <article class="contact-card" role="article">
                <div class="contact-icon" aria-hidden="true">
                    <i class="fas fa-phone" aria-hidden="true"></i>
                </div>
                <div class="contact-info">
                    <h3 class="contact-title"><?php echo htmlspecialchars($lang['contact_info'] ?? 'Contact Information'); ?></h3>
                    <div class="contact-details">
                        <p class="contact-item">
                            <span class="contact-label">Telp.:</span>
                            <a href="tel:08128400564" class="contact-link">08128400564</a>
                        </p>
                        <p class="contact-item">
                            <span class="contact-label">WA:</span>
                            <a href="https://wa.me/62816939419" class="contact-link" target="_blank" rel="noopener noreferrer">0816 9394 19</a>
                        </p>
                        <p class="contact-item">
                            <span class="contact-label">Website:</span>
                            <a href="https://www.gotm.co.id" class="contact-link" target="_blank" rel="noopener noreferrer">www.gotm.co.id</a>
                        </p>
                        <p class="contact-item">
                            <span class="contact-label">Email:</span>
                            <a href="mailto:info.globaltm@gmail.com" class="contact-link">info.globaltm@gmail.com</a>
                        </p>
                    </div>
                </div>
            </article>
            
        </div>
        
        <!-- Contact Form Section -->
        <div class="contact-form-section">
            <div class="form-container">
                <div class="form-header">
                    <h3><?php echo htmlspecialchars($lang['contact_form_title'] ?? 'Send us a Message'); ?></h3>
                    <p><?php echo htmlspecialchars($lang['contact_form_subtitle'] ?? 'We would love to hear from you. Send us a message and we will respond as soon as possible.'); ?></p>
                </div>
                
                <form class="contact-form" id="contactForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name"><?php echo htmlspecialchars($lang['form_name'] ?? 'Full Name'); ?></label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email"><?php echo htmlspecialchars($lang['form_email'] ?? 'Email Address'); ?></label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone"><?php echo htmlspecialchars($lang['form_phone'] ?? 'Phone Number'); ?></label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="subject"><?php echo htmlspecialchars($lang['form_subject'] ?? 'Subject'); ?></label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message"><?php echo htmlspecialchars($lang['form_message'] ?? 'Message'); ?></label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <span><?php echo htmlspecialchars($lang['form_submit'] ?? 'Send Message'); ?></span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Map Section -->
        <div class="map-section">
            <div class="map-container">
                <h3><?php echo htmlspecialchars($lang['map_title'] ?? 'Our Location'); ?></h3>
                <div class="map-wrapper">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.123456789!2d106.123456789!3d-6.123456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sPerkampungan%20Industri%20Kecil!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid"
                        width="100%" 
                        height="400" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
        
        <!-- Social Media Section -->
        <div class="social-section">
            <div class="social-container">
                <h3><?php echo htmlspecialchars($lang['social_title'] ?? 'Follow Us'); ?></h3>
                <p><?php echo htmlspecialchars($lang['social_subtitle'] ?? 'Stay connected with us on social media'); ?></p>
                <div class="social-links">
                    <a href="#" class="social-link facebook" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                        <span>Facebook</span>
                    </a>
                    <a href="#" class="social-link twitter" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                        <span>Twitter</span>
                    </a>
                    <a href="#" class="social-link linkedin" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                        <span>LinkedIn</span>
                    </a>
                    <a href="#" class="social-link instagram" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                        <span>Instagram</span>
                    </a>
                    <a href="https://wa.me/62816939419" class="social-link whatsapp" aria-label="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
        
    </div>
</section>