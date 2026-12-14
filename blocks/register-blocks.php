<?php
/**
 * Stride & Glide — blocks/register-blocks.php
 * Registers the microsite Gutenberg blocks.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'stride_glide_register_blocks' );
function stride_glide_register_blocks() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	$blocks = array(
		'stride_glide/hero-video',
		'stride_glide/moving-marquee',
		'stride_glide/route-map',
		'stride_glide/stats-dashboard',
		'stride_glide/cartoon-illustrations',
	);

	foreach ( $blocks as $block ) {
		$args = array(
			'render_callback' => 'stride_glide_render_' . str_replace( array( '/', '-' ), '_', $block ),
		);
		if ( 'stride_glide/hero-video' === $block ) {
			$args['attributes'] = array(
				'videoUrl' => array( 'type' => 'string', 'default' => '' ),
				'title'    => array( 'type' => 'string', 'default' => '' ),
				'subtitle' => array( 'type' => 'string', 'default' => '' ),
			);
		}
		register_block_type( $block, $args );
	}
}

/** Hero video block render. */
function stride_glide_render_stride_glide_hero_video( $attributes ) {
	$video = esc_url( $attributes['videoUrl'] ?? '' );
	$title = esc_html( $attributes['title'] ?? 'Skate. Run. Explore.' );
	$subtitle = esc_html( $attributes['subtitle'] ?? '' );
	ob_start(); ?>
	<section class="sg-hero">
		<?php if ( $video ) : ?>
			<video class="sg-hero-video" autoplay loop muted playsinline>
				<source src="<?php echo $video; ?>" type="video/mp4">
			</video>
		<?php endif; ?>
		<div class="sg-hero__overlay">
			<div class="sg-container">
				<div class="sg-hero__content">
					<div class="sg-hero__left">
						<p class="sg-eyebrow">Now accepting members</p>
						<h1 class="sg-hero__title"><?php echo $title; ?></h1>
						<?php if ( $subtitle ) : ?><p class="sg-subtitle"><?php echo $subtitle; ?></p><?php endif; ?>
						<a href="#skating" class="sg-btn sg-btn--gold">Explore the Routes</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Moving marquee block render. */
function stride_glide_render_stride_glide_moving_marquee( $attributes ) {
	ob_start(); ?>
	<section class="sg-marquee-wrap">
		<div class="sg-container">
			<p class="sg-eyebrow">On the move, around Bexleyheath & Dartford</p>
			<div class="sg-marquee-track">
				<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
					<div class="sg-marquee-item">
						<img src="https://images.unsplash.com/photo-1486218119243-13883505764c?w=800&amp;q=80" alt="Skater on the move" loading="lazy">
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Route map block render. */
function stride_glide_render_stride_glide_route_map( $attributes ) {
	ob_start(); ?>
	<section class="sg-section">
		<div class="sg-container">
			<p class="sg-eyebrow">Skating & running routes</p>
			<h2 class="sg-title sg-title--serif" style="font-size:clamp(1.8rem,3vw,2.6rem);">Mapped for safety</h2>
			<div class="sg-map-wrap" id="sg-map-wrap"><div id="sg-map"></div></div>
			<p class="sg-map-caption">Interactive skating & running route map &mdash; click a marker for route details.</p>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Stats dashboard block render. */
function stride_glide_render_stride_glide_stats_dashboard( $attributes ) {
	ob_start(); ?>
	<section class="sg-section sg-section--ink">
		<div class="sg-container">
			<p class="sg-eyebrow">By the numbers</p>
			<h2 class="sg-title sg-title--serif" style="font-size:clamp(1.8rem,3vw,2.8rem);">Our impact</h2>
			<div class="sg-dashboard">
				<div class="sg-stat sg-stat--gold"><div class="sg-stat__number" data-target="48">0</div><div class="sg-stat__label">Routes mapped</div></div>
				<div class="sg-stat"><div class="sg-stat__number" data-target="186">0</div><div class="sg-stat__label">Km of trails mapped</div></div>
				<div class="sg-stat sg-stat--gold"><div class="sg-stat__number" data-target="1250">0</div><div class="sg-stat__label">Skaters & runners weekly</div></div>
				<div class="sg-stat"><div class="sg-stat__number" data-target="99">0</div><div class="sg-stat__label">% would return</div></div>
			</div>
			<div class="sg-bento" style="margin-top:4rem;">
				<div class="sg-bento__tile"><span class="sg-bento__icon">🐾</span><div class="sg-bento__title">Routes mapped</div><div class="sg-bento__value">64</div></div>
				<div class="sg-bento__tile"><span class="sg-bento__icon">🦴</span><div class="sg-bento__title">Longest route</div><div class="sg-bento__value">12.4 km</div></div>
				<div class="sg-bento__tile"><span class="sg-bento__icon">🕒</span><div class="sg-bento__title">Difficulty range</div><div class="sg-bento__value">Easy to hard</div></div>
				<div class="sg-bento__tile"><span class="sg-bento__icon">🎗️</span><div class="sg-bento__title">Surface checked</div><div class="sg-bento__value">100%</div></div>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Cartoon illustrations block render. */
function stride_glide_render_stride_glide_cartoon_illustrations( $attributes ) {
	ob_start(); ?>
	<section class="sg-section sg-section--stone sg-cartoons">
		<div class="sg-container">
			<p class="sg-eyebrow">Premium details</p>
			<h2 class="sg-title sg-title--serif" style="font-size:clamp(1.8rem,3vw,2.6rem);">Every little detail matters</h2>
			<p class="sg-subtitle" style="margin-top:1rem;">Surface-checked routes, graded trails and photo-verified route maps &mdash; professional standards for skating and running.</p>
		</div>
	</section>
	<?php return ob_get_clean();
}
