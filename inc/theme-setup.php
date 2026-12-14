<?php
/**
 * Stride & Glide — theme-setup.php
 * Theme supports and nav menu registration.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_theme_support( 'title-tag' );
add_theme_support( 'post-thumbnails' );
add_theme_support( 'custom-logo' );
add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'gallery', 'caption' ) );
add_theme_support( 'align-wide' );

register_nav_menus( array(
	'primary' => __( 'Primary Navigation', 'stride-glide' ),
) );
