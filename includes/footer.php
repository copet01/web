<?php
/**
 * Footer Template
 * 
 * This file contains the footer section with company information,
 * navigation links, services, and contact details.
 * 
 * @author PT. Global Teknologi Mandiri
 * @version 1.0
 */
?>

<!-- Main Footer Section -->
<footer class="main-footer" role="contentinfo">
    <div class="container">
        
        <!-- Footer Content -->
        <div class="footer-content">
            
            <!-- About Company Column -->
            <div class="footer-column">
                <h3 class="footer-title"><?php echo htmlspecialchars($lang['footer_about'] ?? 'About Us'); ?></h3>
                <p class="footer-description"><?php echo htmlspecialchars($lang['footer_about_desc'] ?? 'PT. GLOBAL TEKNOLOGI MANDIRI is a company engaged in Information Technology (IT) services & products that is committed to providing the best technology solutions to support the smooth running of client businesses.'); ?></p>
                
                <!-- Social Media Links -->
                <div class="social-links" role="list">
                    <a href="#" class="social-link" aria-label="Facebook" title="Follow us on Facebook">
                        <i class="fab fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter" title="Follow us on Twitter">
                        <i class="fab fa-twitter" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="LinkedIn" title="Connect with us on LinkedIn">
                        <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram" title="Follow us on Instagram">
                        <i class="fab fa-instagram" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links Column -->
            <div class="footer-column">
                <h3 class="footer-title"><?php echo htmlspecialchars($lang['footer_links'] ?? 'Quick Links'); ?></h3>
                <nav class="footer-nav" role="navigation">
                    <ul class="footer-nav-list">
                        <li class="footer-nav-item">
                            <a href="index.php?page=home" class="footer-nav-link">
                                <?php echo htmlspecialchars($lang['nav_home'] ?? 'Home'); ?>
                            </a>
                        </li>
                        <li class="footer-nav-item">
                            <a href="index.php?page=about" class="footer-nav-link">
                                <?php echo htmlspecialchars($lang['nav_about'] ?? 'About'); ?>
                            </a>
                        </li>
                        <li class="footer-nav-item">
                            <a href="index.php?page=services" class="footer-nav-link">
                                <?php echo htmlspecialchars($lang['nav_services'] ?? 'Services'); ?>
                            </a>
                        </li>
                        <li class="footer-nav-item">
                            <a href="index.php?page=clients" class="footer-nav-link">
                                <?php echo htmlspecialchars($lang['nav_clients'] ?? 'Clients'); ?>
                            </a>
                        </li>
                        <li class="footer-nav-item">
                            <a href="index.php?page=contact" class="footer-nav-link">
                                <?php echo htmlspecialchars($lang['nav_contact'] ?? 'Contact'); ?>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            
            <!-- Services Column -->
            <div class="footer-column">
                <h3 class="footer-title"><?php echo htmlspecialchars($lang['footer_services'] ?? 'Our Services'); ?></h3>
                <ul class="footer-services-list">
                    <li class="footer-service-item">
                        <i class="fas fa-check" aria-hidden="true"></i>
                        <span>Custom Application Development</span>
                    </li>
                    <li class="footer-service-item">
                        <i class="fas fa-check" aria-hidden="true"></i>
                        <span>Network Design & Development</span>
                    </li>
                    <li class="footer-service-item">
                        <i class="fas fa-check" aria-hidden="true"></i>
                        <span>Service Center & Maintenance</span>
                    </li>
                    <li class="footer-service-item">
                        <i class="fas fa-check" aria-hidden="true"></i>
                        <span>Hardware & POS Peripheral Supplies</span>
                    </li>
                    <li class="footer-service-item">
                        <i class="fas fa-check" aria-hidden="true"></i>
                        <span>Repair Container</span>
                    </li>
                </ul>
            </div>
            
            <!-- Contact Information Column -->
            <div class="footer-column">
                <h3 class="footer-title"><?php echo htmlspecialchars($lang['footer_contact'] ?? 'Contact Us'); ?></h3>
                <address class="footer-address">
                    <ul class="footer-contact-list">
                        <li class="footer-contact-item">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <span>Perkampungan Industri Kecil (PIK), Jl. Penggilingan Raya Blok F No.15 Jakarta Timur</span>
                        </li>
                        <li class="footer-contact-item">
                            <i class="fas fa-phone" aria-hidden="true"></i>
                            <a href="tel:08128400564" class="footer-contact-link">08128400564</a>
                        </li>
                        <li class="footer-contact-item">
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                            <a href="mailto:info.globaltm@gmail.com" class="footer-contact-link">info.globaltm@gmail.com</a>
                        </li>
                        <li class="footer-contact-item">
                            <i class="fas fa-globe" aria-hidden="true"></i>
                            <a href="https://www.gotm.co.id" class="footer-contact-link" target="_blank" rel="noopener noreferrer">www.gotm.co.id</a>
                        </li>
                    </ul>
                </address>
            </div>
            
        </div>
        
        <!-- Copyright Section -->
        <div class="copyright">
            <p class="copyright-text">&copy; <?php echo date('Y'); ?> Celvin Hasian Agian. All Rights Reserved.</p>
        </div>
        
    </div>
</footer>

<!-- JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
        crossorigin="anonymous"></script>

<!-- Custom JavaScript -->
<script src="assets/js/script.js"></script>

</body>
</html>