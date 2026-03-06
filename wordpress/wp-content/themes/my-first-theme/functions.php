<?php
/**
 * My First Theme - Theme Functions
 *
 * This file runs when WordPress loads the theme.
 * It's the central place to set up your theme:
 * - Enqueue (load) CSS and JavaScript
 * - Register navigation menus
 * - Add theme support features
 * - Define custom post types, taxonomies, etc.
 */

// ======================================================
// 1. ENQUEUE STYLES AND SCRIPTS
// ======================================================

/**
 * Load the theme's stylesheet.
 *
 * 'wp_enqueue_scripts' runs on every front-end page.
 * It ensures our stylesheet loads at the right time,
 * after WordPress' core styles, so we can override them if needed.
 */
add_action('wp_enqueue_scripts', function() {
    // Load the main style.css from the theme root
    wp_enqueue_style(
        'my-first-theme-style',           // Unique handle/ID for this stylesheet
        get_stylesheet_uri(),              // URL to style.css (WordPress function for theme root)
        array(),                           // Dependencies (other stylesheets to load before this)
        wp_get_theme()->get('Version')     // Version number (cache buster — change when you update)
    );
});

// ======================================================
// 2. ADD THEME SUPPORT
// ======================================================

/**
 * 'after_setup_theme' is the right hook to add theme support.
 * It runs early, before most other code.
 */
add_action('after_setup_theme', function() {

    // Enable featured images (post thumbnails)
    // This allows posts to have a "Featured Image" in the editor
    add_theme_support('post-thumbnails');

    // Enable automatic <title> tag in the <head>
    // WordPress will automatically output <title>Your Site | Page Name</title>
    add_theme_support('title-tag');

    // Enable HTML5 markup for search form, comment form, and comment list
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
});

// ======================================================
// 3. REGISTER NAVIGATION MENUS
// ======================================================

/**
 * Register navigation menu locations.
 * This allows the WordPress admin to assign menus to specific places in the theme.
 *
 * In Appearance → Menus, users can create a menu and assign it to "Primary Menu".
 * Then in our templates (header.php), we call wp_nav_menu() to display it.
 */
register_nav_menus(array(
    'primary' => __('Primary Menu', 'my-first-theme'),
));

// ======================================================
// END OF THEME SETUP
// ======================================================
