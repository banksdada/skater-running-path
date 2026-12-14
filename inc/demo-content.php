<?php
/**
 * Stride & Glide — demo-content.php
 * Optional demo-content importer.
 *
 * ONLY runs when STRIDE_GLIDE_DEMO_CONTENT is defined as true (e.g. in wp-config.php).
 * This keeps the theme safe on production sites while letting you preview filler
 * content on a staging install.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'STRIDE_GLIDE_DEMO_CONTENT' ) || ! STRIDE_GLIDE_DEMO_CONTENT ) {
	return;
}

add_action( 'admin_init', 'stride_glide_maybe_import_demo_content' );
function stride_glide_maybe_import_demo_content() {
	if ( get_option( 'stride_glide_demo_content_imported', false ) ) {
		return;
	}

	$data_file = STRIDE_GLIDE_THEME_DIR . '/demo-content.json';
	if ( ! file_exists( $data_file ) ) {
		return;
	}

	$data = json_decode( file_get_contents( $data_file ), true );
	if ( ! is_array( $data ) ) {
		return;
	}

	foreach ( $data as $post_type => $items ) {
		if ( ! post_type_exists( $post_type ) ) {
			continue;
		}
		foreach ( $items as $item ) {
			$post_id = wp_insert_post( array(
				'post_type'   => $post_type,
				'post_title'  => $item['title'],
				'post_content'=> $item['content'],
				'post_status' => 'publish',
			) );
			if ( $post_id && ! empty( $item['meta'] ) ) {
				foreach ( $item['meta'] as $key => $value ) {
					add_post_meta( $post_id, $key, $value, true );
				}
			}
		}
	}

	update_option( 'stride_glide_demo_content_imported', true );
}
