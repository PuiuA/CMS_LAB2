<?php
/**
 * Functions and definitions for Simple Clean Theme
 *
 * @package Simple_Clean_Theme
 */

function simple_clean_theme_enqueue_styles() {
    wp_enqueue_style(
        'simple-clean-theme-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );
}

add_action( 'wp_enqueue_scripts', 'simple_clean_theme_enqueue_styles' );