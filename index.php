<?php
/**
 * Main Index File
 * 
 * This is the main entry point for the company profile website.
 * It handles page routing and includes the appropriate content.
 * 
 * @author PT. Global Teknologi Mandiri
 * @version 1.0
 */

// Include configuration and setup
require_once 'config.php';

// Include header template
include 'includes/header.php';

// Include the appropriate page content based on current page
switch ($page) {
    case 'about':
        include 'pages/about.php';
        break;
        
    case 'services':
        include 'pages/services.php';
        break;
        
    case 'clients':
        include 'pages/clients.php';
        break;
        
    case 'contact':
        include 'pages/contact.php';
        break;
        
    case 'home':
    default:
        include 'pages/home.php';
        break;
}

// Include footer template
include 'includes/footer.php';
?>