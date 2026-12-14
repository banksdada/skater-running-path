<?php
/**
 * Template Name: Microsite (full width)
 *
 * Stride & Glide — page-microsite.php
 * Full-width microsite page template (canonical location: theme root).
 *
 * If the page has no blocks/content yet, all microsite sections are
 * rendered automatically in order, so choosing this template is
 * enough to see the full microsite on the published page.
 *
 * @package Stride & Glide
 */

get_header();
?>

<main class="site-main sg-microsite" id="primary" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		ob_start();
		the_content();
		$page_content = ob_get_clean();
		echo $page_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered post content.
		if ( '' === trim( $page_content ) ) :
			echo stride_glide_render_stride_glide_hero_video( array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo stride_glide_render_stride_glide_moving_marquee( array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo stride_glide_render_stride_glide_stats_dashboard( array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo stride_glide_render_stride_glide_route_map( array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo stride_glide_render_stride_glide_cartoon_illustrations( array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo stride_glide_render_stride_glide_join_cta( array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		endif;
	endwhile;
	?>
</main>

<?php get_footer(); ?>
