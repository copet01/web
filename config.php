<?php
/**
 * Configuration File
 * 
 * This file handles session management, language switching,
 * and page routing for the company profile website.
 * 
 * @author PT. Global Teknologi Mandiri
 * @version 1.0
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set default language if not set
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'id';
}

// Handle language switching
if (isset($_GET['lang']) && in_array($_GET['lang'], ['id', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
    
    // Redirect to remove lang parameter from URL for clean URLs
    $redirect_url = strtok($_SERVER['REQUEST_URI'], '?');
    header("Location: $redirect_url");
    exit();
}

// Include the appropriate language file
$lang_file = 'lang/' . $_SESSION['lang'] . '.php';
if (file_exists($lang_file)) {
    $lang = require_once $lang_file;
} else {
    // Fallback to Indonesian if language file doesn't exist
    $lang = require_once 'lang/id.php';
}

// Get and validate current page
$page = isset($_GET['page']) ? trim($_GET['page']) : 'home';
$allowed_pages = ['home', 'about', 'services', 'clients', 'contact'];

// Validate page parameter to prevent directory traversal
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Sanitize page parameter
$page = htmlspecialchars($page, ENT_QUOTES, 'UTF-8');
?>