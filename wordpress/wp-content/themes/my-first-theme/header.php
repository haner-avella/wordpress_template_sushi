<?php
/**
 * My First Theme - Header Template
 *
 * This file is included at the top of every page using get_header().
 *
 * It contains:
 * - HTML document structure (DOCTYPE, <html>, <head>, opening <body>)
 * - wp_head() hook (where WordPress and plugins inject styles, scripts, and meta tags)
 * - Site title and tagline
 * - Primary navigation menu
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php
    /**
     * wp_head() is a critical hook.
     *
     * WordPress calls this to output:
     * - The <title> tag (if 'title-tag' theme support is added)
     * - CSS stylesheets (wp_enqueue_style)
     * - Meta tags and links
     * - JavaScript in the <head>
     * - Anything plugins want to add
     *
     * It MUST be included before closing </head> or WordPress features will break.
     */
    wp_head();
    ?>
</head>

<body <?php body_class(); ?>>
    <?php
    /**
     * wp_body_open() hook runs right after <body> opens.
     * Plugins and themes use it to inject code at the start of the body.
     *
     * IMPORTANT: This is required for some WordPress features and plugins.
     */
    wp_body_open();
    ?>

    <!-- SITE HEADER -->
    <header class="site-header">
        <div class="container">
            <!-- Header top: logo, nav, and action button on one line -->
            <div class="site-header-top">
                <!-- SITE LOGO -->
                <?php
                $logo_url = get_theme_mod(
                    'vegusnath_logo_image',
                    get_template_directory_uri() . '/assets/images/vegusnath.png'
                );
                ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo-link">
                    <img
                        src="<?php echo esc_url($logo_url); ?>"
                        alt="<?php echo esc_attr(bloginfo('name')); ?>"
                        class="site-logo"
                    >
                </a>

                <!-- MOBILE MENU TOGGLE BUTTON (hamburger) -->
                <button class="mobile-menu-toggle" aria-label="<?php esc_attr_e('Toggle menu', 'my-first-theme'); ?>">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <!-- PRIMARY NAVIGATION MENU -->
                <nav class="primary-menu">
                    <?php
                    /**
                     * wp_nav_menu() displays a registered menu.
                     *
                     * 'theme_location' => 'primary'
                     *   This matches the 'primary' menu location we registered in functions.php.
                     *   Users assign their menu to this location in WordPress admin.
                     *
                     * 'fallback_cb' => 'wp_page_menu'
                     *   If no menu is assigned, show a fallback menu of pages instead.
                     */
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'nav-menu',
                        'fallback_cb'    => 'wp_page_menu',
                    ));
                    ?>
                </nav><!-- .primary-menu -->

                <!-- ACTION BUTTON -->
                <?php
                $cta_text = get_theme_mod('vegusnath_cta_button_text', __('Get Started', 'my-first-theme'));
                $cta_url = get_theme_mod('vegusnath_cta_button_url', '#');
                ?>
                <a href="<?php echo esc_url($cta_url); ?>" class="cta-button">
                    <?php echo esc_html($cta_text); ?>
                </a>
            </div><!-- .site-header-top -->
        </div><!-- .container -->
    </header><!-- .site-header -->

    <!-- MAIN CONTENT AREA -->
    <main id="main" class="site-main">
        <div class="container">
