<?php
/**
 * About Page Content
 * 
 * This file contains the main content section for the about page,
 * displaying company information and description.
 * 
 * @author PT. Global Teknologi Mandiri
 * @version 1.0
 */
?>

<!-- Main Content Section -->
<section class="content-section" role="main">
    <div class="container">
        
        <!-- About Content -->
        <div class="about-content">
            
            <!-- About Text Content -->
            <div class="about-text">
                <div class="text-content">
                    <p class="about-paragraph"><?php echo htmlspecialchars($lang['about_p1'] ?? 'PT. Global Teknologi Mandiri is a leading technology company dedicated to providing innovative solutions for businesses worldwide.'); ?></p>
                    
                    <p class="about-paragraph"><?php echo htmlspecialchars($lang['about_p2'] ?? 'With years of experience in the technology industry, we have built a strong reputation for delivering high-quality services and cutting-edge solutions.'); ?></p>
                    
                    <p class="about-paragraph"><?php echo htmlspecialchars($lang['about_p3'] ?? 'Our team consists of highly skilled professionals who are passionate about technology and committed to helping our clients achieve their business goals.'); ?></p>
                    
                    <p class="about-paragraph"><?php echo htmlspecialchars($lang['about_p4'] ?? 'We believe in continuous innovation and staying ahead of the latest technological trends to provide our clients with the best possible solutions.'); ?></p>
                </div>
            </div>
            
        </div>
        
    </div>
</section>