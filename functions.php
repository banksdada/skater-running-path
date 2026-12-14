<?php
/**
 * Stride & Glide Microsite — functions.php
 * Theme setup, post types, Gutenberg blocks, asset enqueuing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STRIDE_GLIDE_THEME_DIR', get_template_directory() );
define( 'STRIDE_GLIDE_THEME_URI', get_template_directory_uri() );

require_once STRIDE_GLIDE_THEME_DIR . '/inc/theme-setup.php';
require_once STRIDE_GLIDE_THEME_DIR . '/inc/custom-post-types.php';
require_once STRIDE_GLIDE_THEME_DIR . '/blocks/register-blocks.php';
require_once STRIDE_GLIDE_THEME_DIR . '/inc/demo-content.php';

/**
 * Theme setup hooks.
 */
add_action( 'after_setup_theme', 'stride_glide_theme_setup' );
function stride_glide_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	add_theme_support( 'align-wide' );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'stride-glide' ),
	) );

	// Customizer color settings for brand accent.
	add_action( 'customize_register', 'stride_glide_customizer' );
}

/**
 * Register customizer settings.
 */
function stride_glide_customizer( $wp_customize ) {
	$wp_customize->add_section( 'stride_glide_brand', array(
		'title'    => __( 'Stride & Glide Brand', 'stride-glide' ),
		'priority' => 35,
	) );

	$wp_customize->add_setting( 'stride_glide_accent_color', array(
		'default'           => '#0891b2',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( 'stride_glide_accent_color', array(
		'type'    => 'color',
		'label'   => __( 'Accent colour', 'stride-glide' ),
		'section' => 'stride_glide_brand',
	) );

	$wp_customize->add_setting( 'stride_glide_map_tiles', array(
		'default'           => 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( array(
		'type'              => 'url',
		'label'             => __( 'Leaflet map tile URL', 'stride-glide' ),
		'section'           => 'stride_glide_brand',
		'description'       => __( 'Tile source for the interactive skating-running-route map.', 'stride-glide' ),
	) );
}

/**
 * Route data for the interactive map (from Skating/Running Routes posts).
 */
function stride_glide_map_data() {
	$items = array();
	foreach ( array( 'skating_route' => 'Skating', 'running_route' => 'Running' ) as $post_type => $kind ) {
		$query = new WP_Query( array(
			'post_type'      => $post_type,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'no_found_rows'  => true,
		) );
		foreach ( $query->posts as $post ) {
			$lat = (float) get_post_meta( $post->ID, 'route_lat', true );
			$lng = (float) get_post_meta( $post->ID, 'route_lng', true );
			if ( ! $lat || ! $lng ) {
				continue;
			}
			$meta = trim( implode( ' • ', array_filter( array(
				$kind,
				get_post_meta( $post->ID, 'route_distance', true ),
				get_post_meta( $post->ID, 'route_difficulty', true ),
			) ) ) );
			$items[] = array(
				'name' => get_the_title( $post ),
				'lat'  => $lat,
				'lng'  => $lng,
				'meta' => $meta,
			);
		}
		wp_reset_postdata();
	}
	return array(
		'routes'    => $items,
		'iconUrl'   => STRIDE_GLIDE_THEME_URI . '/assets/img/leaflet/marker-icon.png',
		'icon2xUrl' => STRIDE_GLIDE_THEME_URI . '/assets/img/leaflet/marker-icon-2x.png',
		'shadowUrl' => STRIDE_GLIDE_THEME_URI . '/assets/img/leaflet/marker-shadow.png',
	);
}

/**
 * Enqueue styles & scripts.
 */
add_action( 'wp_enqueue_scripts', 'stride_glide_assets' );
function stride_glide_assets() {
	wp_enqueue_style( 'stride_glide-style', get_stylesheet_uri(), array(), '1.0.4' );
	wp_enqueue_style( 'stride_glide-core', STRIDE_GLIDE_THEME_URI . '/assets/css/microsite.css', array( 'stride_glide-style' ), '1.0.4' );
	wp_enqueue_style( 'stride_glide-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;0,9..144,700;1,9..144,700&family=Spline+Sans+Mono:wght@400;600&display=swap', array(), '1.0.4' );

	// Leaflet (map) — loaded where the route-map block is present.
	wp_enqueue_style( 'leaflet-css', STRIDE_GLIDE_THEME_URI . '/assets/vendor/leaflet.css', array( 'stride_glide-style' ), '1.9.4' );
	wp_enqueue_script( 'leaflet-js', STRIDE_GLIDE_THEME_URI . '/assets/vendor/leaflet.js', array(), '1.9.4', true );

	wp_enqueue_script( 'stride_glide-main', STRIDE_GLIDE_THEME_URI . '/assets/js/microsite.js', array( 'leaflet-js' ), '1.0.4', true );

	wp_localize_script( 'stride_glide-main', 'stride-glide', array(
		'mapTiles'      => esc_url_raw( get_theme_mod( 'stride_glide_map_tiles', 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png' ) ),
		'mapData'       => stride_glide_map_data(),
		'heroVideoUrl'  => esc_url_raw( get_theme_mod( 'stride_glide_hero_video', '' ) ),
		'nonce'         => wp_create_nonce( 'wp_rest' ),
	) );
}

/**
 * Enqueue editor-side block registration so the blocks appear in the
 * Gutenberg inserter (server registration alone is not enough).
 */
add_action( 'enqueue_block_editor_assets', 'stride_glide_block_editor_assets' );
function stride_glide_block_editor_assets() {
	wp_enqueue_script(
		'stride-glide-blocks-editor',
		STRIDE_GLIDE_THEME_URI . '/assets/js/blocks-editor.js',
		array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element' ),
		'1.0.4',
		true
	);
}

/**
 * Register the microsite full-width page template.
 */
add_filter( 'theme_page_templates', 'stride_glide_page_templates' );
function stride_glide_page_templates( $templates ) {
	$templates['page-microsite.php'] = __( 'Microsite (full width)', 'stride-glide' );
	return $templates;
}

/**
 * Custom body class for the microsite template.
 */
add_filter( 'body_class', 'stride_glide_body_class' );
function stride_glide_body_class( $classes ) {
	if ( is_page_template( 'page-microsite.php' ) ) {
		$classes[] = 'sg-microsite';
	}
	return $classes;
}
