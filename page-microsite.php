<?php
/**
 * Template Name: Microsite (full width)
 *
 * Stride & Glide — page-microsite.php
 * Full-width microsite page template (canonical location: theme root).
 *
 * @package Stride & Glide
 */

get_header();
?>

<main class="site-main sg-microsite" id="primary" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>

<?php get_footer(); ?>
