<?php
/**
 * Header Template
 * 
 * This file contains the HTML head section, header navigation,
 * and hero slider for the company profile website.
 * 
 * @author PT. Global Teknologi Mandiri
 * @version 1.0
 */

// Ensure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Asset paths (single source of truth)
$assetLogo = 'assets/img/logo.jpeg';
$assetFavicon = 'assets/img/logo.jpeg';
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($_SESSION['lang'] ?? 'id'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($lang['meta_description'] ?? 'Company Profile'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($lang['meta_keywords'] ?? 'technology, company, profile'); ?>">
    <meta name="author" content="PT. Global Teknologi Mandiri">
    
    <title><?php echo htmlspecialchars($lang['site_title'] ?? 'Company Profile'); ?></title>
    
    <!-- External CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="<?php echo htmlspecialchars($assetFavicon); ?>">
    <link rel="shortcut icon" href="<?php echo htmlspecialchars($assetFavicon); ?>">
    <link rel="apple-touch-icon" href="<?php echo htmlspecialchars($assetFavicon); ?>">
</head>
<body>
    <!-- Main Header Section -->
    <header class="main-header">
        <div class="container">
            <div class="header-container">
                
                <!-- Company Logo and Name -->
                <div class="logo-container">
                    <div class="logo">
                        <img src="<?php echo htmlspecialchars($assetLogo); ?>" alt="Company Logo">
                    </div>
                    <div class="company-info">
                        <div class="company-name">PT. GLOBAL TEKNOLOGI MANDIRI</div>
                        <div class="company-tagline"><?php echo htmlspecialchars($lang['tagline'] ?? 'Innovation in Technology'); ?></div>
                    </div>
                </div>
                
                <!-- Main Navigation -->
                <nav class="main-navigation" role="navigation">
                    <ul class="nav-list">
                        <li class="nav-item">
                            <a href="index.php?page=home" 
                               class="nav-link <?php echo ($page == 'home') ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($lang['nav_home'] ?? 'Home'); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?page=about" 
                               class="nav-link <?php echo ($page == 'about') ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($lang['nav_about'] ?? 'About'); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?page=services" 
                               class="nav-link <?php echo ($page == 'services') ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($lang['nav_services'] ?? 'Services'); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?page=clients" 
                               class="nav-link <?php echo ($page == 'clients') ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($lang['nav_clients'] ?? 'Clients'); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?page=contact" 
                               class="nav-link <?php echo ($page == 'contact') ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($lang['nav_contact'] ?? 'Contact'); ?>
                            </a>
                        </li>
                    </ul>
                </nav>
                
                <!-- Language Switcher -->
                <div class="language-switcher">
                    <a href="?lang=id" 
                       class="lang-link <?php echo ($_SESSION['lang'] == 'id') ? 'active' : ''; ?>"
                       title="Bahasa Indonesia">
                        <?php echo htmlspecialchars($lang['lang_id'] ?? 'ID'); ?>
                    </a>
                    <a href="?lang=en" 
                       class="lang-link <?php echo ($_SESSION['lang'] == 'en') ? 'active' : ''; ?>"
                       title="English">
                        <?php echo htmlspecialchars($lang['lang_en'] ?? 'EN'); ?>
                    </a>
                </div>
                
            </div>
        </div>
    </header>

    <?php if ($page == 'home'): ?>
    <!-- Hero Slider Section - Only shown on home page -->
    <section class="hero-slider" role="banner">
        
        <!-- Slide 1 -->
        <div class="slide active" 
             style="background-image: url('assets/img/slide1.jpg')"
             data-slide="1">
            <div class="slide-content">
                <h1><?php echo htmlspecialchars($lang['slide1_title'] ?? 'Welcome to Our Company'); ?></h1>
                <p><?php echo htmlspecialchars($lang['slide1_subtitle'] ?? 'Innovation and Excellence in Technology'); ?></p>
                <a href="index.php?page=about" class="btn-primary-custom">
                    <?php echo htmlspecialchars($lang['slide1_btn'] ?? 'Learn More'); ?>
                </a>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="slide" 
             style="background-image: url('assets/img/slide2.jpg')"
             data-slide="2">
            <div class="slide-content">
                <h1><?php echo htmlspecialchars($lang['slide2_title'] ?? 'Our Services'); ?></h1>
                <p><?php echo htmlspecialchars($lang['slide2_subtitle'] ?? 'Comprehensive Technology Solutions'); ?></p>
                <a href="index.php?page=services" class="btn-primary-custom">
                    <?php echo htmlspecialchars($lang['slide2_btn'] ?? 'View Services'); ?>
                </a>
            </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="slide" 
             style="background-image: url('assets/img/slide3.jpg')"
             data-slide="3">
            <div class="slide-content">
                <h1><?php echo htmlspecialchars($lang['slide3_title'] ?? 'About Us'); ?></h1>
                <p><?php echo htmlspecialchars($lang['slide3_subtitle'] ?? 'Your Trusted Technology Partner'); ?></p>
                <a href="index.php?page=about" class="btn-primary-custom">
                    <?php echo htmlspecialchars($lang['slide3_btn'] ?? 'Discover More'); ?>
                </a>
            </div>
        </div>
        
        <!-- Slider Controls -->
        <div class="slider-controls" role="tablist">
            <button class="slider-dot active" 
                    onclick="currentSlide(1)" 
                    role="tab" 
                    aria-label="Go to slide 1">
            </button>
            <button class="slider-dot" 
                    onclick="currentSlide(2)" 
                    role="tab" 
                    aria-label="Go to slide 2">
            </button>
            <button class="slider-dot" 
                    onclick="currentSlide(3)" 
                    role="tab" 
                    aria-label="Go to slide 3">
            </button>
        </div>
        
        <!-- Slider Navigation -->
        <div class="slider-nav">
            <button class="slider-btn" 
                    onclick="changeSlide(-1)" 
                    aria-label="Previous slide">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button class="slider-btn" 
                    onclick="changeSlide(1)" 
                    aria-label="Next slide">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
        
    </section>
    <?php endif; ?>