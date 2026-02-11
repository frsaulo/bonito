<?php
/**
 * Bonito Eco Tour — Theme Functions
 *
 * @package BonitoEcoTour
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'BONITO_THEME_VERSION', '1.0.0' );
define( 'BONITO_THEME_DIR', get_template_directory() );
define( 'BONITO_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup
 */
function bonito_theme_setup() {
    // Language support
    load_theme_textdomain( 'bonito-ecotour', BONITO_THEME_DIR . '/languages' );

    // Title tag support
    add_theme_support( 'title-tag' );

    // Custom logo support
    add_theme_support( 'custom-logo', array(
        'height'      => 88,
        'width'       => 300,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // HTML5 markup
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => __( 'Menu Principal', 'bonito-ecotour' ),
    ) );
}
add_action( 'after_setup_theme', 'bonito_theme_setup' );

/**
 * Enqueue styles and scripts
 */
function bonito_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'bonito-google-fonts',
        'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600&display=swap',
        array(),
        null
    );

    // Theme stylesheet
    wp_enqueue_style(
        'bonito-style',
        get_stylesheet_uri(),
        array( 'bonito-google-fonts' ),
        BONITO_THEME_VERSION
    );

    // Theme JavaScript
    wp_enqueue_script(
        'bonito-script',
        BONITO_THEME_URI . '/js/script.js',
        array(),
        BONITO_THEME_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'bonito_enqueue_assets' );

/**
 * Helper: Get theme asset URL
 */
function bonito_asset( $path ) {
    return BONITO_THEME_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Custom logo fallback
 */
function bonito_get_logo() {
    if ( has_custom_logo() ) {
        the_custom_logo();
    } else {
        echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="header__logo">';
        echo '<img src="' . esc_url( bonito_asset( 'logo.webp' ) ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="header__logo-img" />';
        echo '</a>';
    }
}

/**
 * Remove WordPress admin bar margin on frontend
 */
function bonito_remove_admin_bar_margin() {
    remove_action( 'wp_head', '_admin_bar_bump_cb' );
}
add_action( 'admin_bar_init', 'bonito_remove_admin_bar_margin' );
