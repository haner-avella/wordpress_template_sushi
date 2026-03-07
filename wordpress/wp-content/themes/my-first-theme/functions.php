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

    // Load mobile menu JavaScript
    wp_enqueue_script(
        'my-first-theme-mobile-menu',     // Unique handle/ID for this script
        get_template_directory_uri() . '/assets/js/mobile-menu.js', // Script URL
        array(),                          // Dependencies
        wp_get_theme()->get('Version'),   // Version number
        true                              // Load in footer (true = after </body>)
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
// 4. CUSTOMIZE THEME SETTINGS (Theme Customizer)
// ======================================================

/**
 * Register customizer settings for theme elements.
 * Allows users to customize logo, button text, and button URL from Appearance → Customize.
 */
add_action('customize_register', function($wp_customize) {
    // ===== LOGO SECTION =====
    $wp_customize->add_section('vegusnath_logo', array(
        'title'       => __('Logo', 'my-first-theme'),
        'description' => __('Configure the site logo', 'my-first-theme'),
        'priority'    => 30,
    ));

    // Add setting for logo image
    $wp_customize->add_setting('vegusnath_logo_image', array(
        'default'           => get_template_directory_uri() . '/assets/images/vegusnath.png',
        'sanitize_callback' => 'esc_url',
    ));

    // Add control for logo image (image uploader)
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'vegusnath_logo_image',
            array(
                'label'       => __('Logo Image', 'my-first-theme'),
                'section'     => 'vegusnath_logo',
                'priority'    => 10,
            )
        )
    );

    // ===== CTA BUTTON SECTION =====
    $wp_customize->add_section('vegusnath_cta_button', array(
        'title'       => __('CTA Button', 'my-first-theme'),
        'description' => __('Configure the call-to-action button in the header', 'my-first-theme'),
        'priority'    => 120,
    ));

    // Add setting for button text
    $wp_customize->add_setting('vegusnath_cta_button_text', array(
        'default'           => __('Get Started', 'my-first-theme'),
        'sanitize_callback' => 'sanitize_text_field',
    ));

    // Add control for button text
    $wp_customize->add_control('vegusnath_cta_button_text', array(
        'label'    => __('Button Text', 'my-first-theme'),
        'section'  => 'vegusnath_cta_button',
        'type'     => 'text',
        'priority' => 10,
    ));

    // Add setting for button URL
    $wp_customize->add_setting('vegusnath_cta_button_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url',
    ));

    // Add control for button URL
    $wp_customize->add_control('vegusnath_cta_button_url', array(
        'label'    => __('Button URL', 'my-first-theme'),
        'section'  => 'vegusnath_cta_button',
        'type'     => 'url',
        'priority' => 20,
    ));
});

// ======================================================
// END OF THEME SETUP
// ======================================================
