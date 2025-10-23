<?php
/**
 * Home Page Content
 * 
 * This file contains the main content section for the home page,
 * displaying the company's services in a card layout.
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
            <h2><?php echo htmlspecialchars($lang['services_title'] ?? 'Our Services'); ?></h2>
            <p><?php echo htmlspecialchars($lang['services_subtitle'] ?? 'Comprehensive technology solutions for your business needs'); ?></p>
        </div>
        
        <!-- Services Grid -->
        <div class="services-container">
            
            <!-- Service Card 1 -->
            <article class="service-card" role="article">
                <div class="service-icon" aria-hidden="true">
                    <i class="fas fa-code" aria-hidden="true"></i>
                </div>
                <div class="service-content">
                    <h3 class="service-title"><?php echo htmlspecialchars($lang['service1_title'] ?? 'Web Development'); ?></h3>
                    <p class="service-description"><?php echo htmlspecialchars($lang['service1_desc'] ?? 'Custom web applications and websites tailored to your business needs'); ?></p>
                </div>
            </article>
            
            <!-- Service Card 2 -->
            <article class="service-card" role="article">
                <div class="service-icon" aria-hidden="true">
                    <i class="fas fa-network-wired" aria-hidden="true"></i>
                </div>
                <div class="service-content">
                    <h3 class="service-title"><?php echo htmlspecialchars($lang['service2_title'] ?? 'Network Solutions'); ?></h3>
                    <p class="service-description"><?php echo htmlspecialchars($lang['service2_desc'] ?? 'Secure and reliable network infrastructure for your organization'); ?></p>
                </div>
            </article>
            
            <!-- Service Card 3 -->
            <article class="service-card" role="article">
                <div class="service-icon" aria-hidden="true">
                    <i class="fas fa-tools" aria-hidden="true"></i>
                </div>
                <div class="service-content">
                    <h3 class="service-title"><?php echo htmlspecialchars($lang['service3_title'] ?? 'Technical Support'); ?></h3>
                    <p class="service-description"><?php echo htmlspecialchars($lang['service3_desc'] ?? '24/7 technical support and maintenance services'); ?></p>
                </div>
            </article>
            
        </div>
        
        <!-- Statistics Section -->
        <div class="stats-section">
            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-number" data-count="50">0</div>
                    <div class="stat-label"><?php echo htmlspecialchars($lang['stat_projects'] ?? 'Projects Completed'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="15">0</div>
                    <div class="stat-label"><?php echo htmlspecialchars($lang['stat_years'] ?? 'Years Experience'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="100">0</div>
                    <div class="stat-label"><?php echo htmlspecialchars($lang['stat_clients'] ?? 'Happy Clients'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="24">0</div>
                    <div class="stat-label"><?php echo htmlspecialchars($lang['stat_support'] ?? 'Hours Support'); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Features Section -->
        <div class="features-section">
            <div class="section-title">
                <h2><?php echo htmlspecialchars($lang['features_title'] ?? 'Why Choose Us'); ?></h2>
                <p><?php echo htmlspecialchars($lang['features_subtitle'] ?? 'We provide the best technology solutions with professional service'); ?></p>
            </div>
            
            <div class="features-container">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($lang['feature1_title'] ?? 'Fast Delivery'); ?></h3>
                    <p><?php echo htmlspecialchars($lang['feature1_desc'] ?? 'Quick and efficient project delivery'); ?></p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($lang['feature2_title'] ?? 'Secure Solutions'); ?></h3>
                    <p><?php echo htmlspecialchars($lang['feature2_desc'] ?? 'High security standards for all projects'); ?></p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($lang['feature3_title'] ?? '24/7 Support'); ?></h3>
                    <p><?php echo htmlspecialchars($lang['feature3_desc'] ?? 'Round-the-clock technical support'); ?></p>
                </div>
            </div>
        </div>
        
    </div>
</section>