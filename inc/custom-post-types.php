<?php
/**
 * Stride & Glide — custom-post-types.php
 * Skating & running route profiles and walking routes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'stride_glide_register_post_types' );
function stride_glide_register_post_types() {
	// Skating & running routes.
	register_post_type( 'skating_route', array(
		'label'      => __( 'Skating Routes', 'stride-glide' ),
		'public'     => true,
		'has_archive' => true,
		'supports'   => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
		'show_in_rest' => true,
		'menu_icon'  => 'dashicons-star-filled',
		'rewrite'    => array( 'slug' => 'skating' ),
	) );

	// Skating & running routes.
	register_post_type( 'running_route', array(
		'label'      => __( 'Running Routes', 'stride-glide' ),
		'public'     => true,
		'has_archive' => true,
		'supports'   => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
		'show_in_rest' => true,
		'menu_icon'  => 'dashicons-map-marker',
		'rewrite'    => array( 'slug' => 'running' ),
	) );
}
