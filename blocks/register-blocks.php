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
		'stride_glide/join-cta',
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
	if ( '' === $video ) {
		// Self-hosted cinematic running footage (Coverr free licence) — replace via block settings.
		$video = STRIDE_GLIDE_THEME_URI . '/assets/video/hero-running.mp4';
	}
	$title = esc_html( $attributes['title'] ?: 'Skate. Run. Explore.' );
	$subtitle = esc_html( $attributes['subtitle'] ?? '' );
	if ( '' === $subtitle ) {
		$subtitle = 'Graded skating and running routes across Bexleyheath and Dartford.';
	}
	ob_start(); ?>
	<section class="sg-hero" id="home">
		<?php if ( $video ) : ?>
			<video class="sg-hero-video" autoplay loop muted playsinline poster="https://images.unsplash.com/photo-1552674605-db6ffd4facb5?w=1600&amp;q=80">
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
	<section class="sg-marquee-wrap" id="skating">
		<div class="sg-container">
			<p class="sg-eyebrow">On the move, around Bexleyheath & Dartford</p>
			<div class="sg-marquee-track">
				<?php
				$marquee_images = array(
					array( 'https://images.unsplash.com/photo-1552674605-db6ffd4facb5?w=800&q=80', 'Runner tying her shoes' ),
					array( 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&q=80', 'Runners on a track' ),
					array( 'https://images.unsplash.com/photo-1547447134-cd3f5c716030?w=800&q=80', 'Skater mid-trick' ),
					array( 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&q=80', 'Workout session outdoors' ),
					array( 'https://images.unsplash.com/photo-1538805060514-97d9cc17730c?w=800&q=80', 'Runner sprinting' ),
					array( 'https://images.unsplash.com/photo-1517649763962-0c623066013b?w=800&q=80', 'Race in motion' ),
				);
				foreach ( $marquee_images as $marquee_image ) :
					?>
					<div class="sg-marquee-item">
						<img src="<?php echo esc_url( $marquee_image[0] ); ?>" alt="<?php echo esc_attr( $marquee_image[1] ); ?>" loading="lazy">
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Route map block render. */
function stride_glide_render_stride_glide_route_map( $attributes ) {
	ob_start(); ?>
	<section class="sg-section" id="routes">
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
	<section class="sg-section sg-section--ink" id="stats">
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

/** Join CTA block render (target for the Join menu link). */
function stride_glide_render_stride_glide_join_cta( $attributes ) {
	ob_start(); ?>
	<section class="sg-section sg-join" id="join">
		<div class="sg-container">
			<div class="sg-join__grid">
				<div class="sg-join__media" aria-hidden="true">
					<img class="sg-join__img sg-join__img--1" src="https://images.unsplash.com/photo-1552674605-db6ffd4facb5?w=800&amp;q=80" alt="" loading="lazy">
					<img class="sg-join__img sg-join__img--2" src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&amp;q=80" alt="" loading="lazy">
					<img class="sg-join__img sg-join__img--3" src="https://images.unsplash.com/photo-1547447134-cd3f5c716030?w=800&amp;q=80" alt="" loading="lazy">
				</div>
				<div class="sg-join__card">
					<p class="sg-eyebrow">Join Stride &amp; Glide</p>
					<h2 class="sg-title sg-title--serif" style="font-size:clamp(1.8rem,3vw,2.6rem);">Plan your next route</h2>
					<p class="sg-subtitle" style="margin:0.75rem 0 1.5rem;">Skating or running around Bexleyheath and Dartford? Tell us your favourite route and help others discover it.</p>
					<form id="sg-join-form" class="sg-join__form" method="post">
						<div class="sg-join__field">
							<label for="sg-join-name"><?php esc_html_e( 'Full name', 'stride-glide' ); ?></label>
							<input id="sg-join-name" name="name" type="text" required autocomplete="name">
						</div>
						<div class="sg-join__field">
							<label for="sg-join-email"><?php esc_html_e( 'Email address', 'stride-glide' ); ?></label>
							<input id="sg-join-email" name="email" type="email" required autocomplete="email">
						</div>
						<div class="sg-join__field">
							<label for="sg-join-phone"><?php esc_html_e( 'Phone (optional)', 'stride-glide' ); ?></label>
							<input id="sg-join-phone" name="phone" type="tel" autocomplete="tel">
						</div>
						<div class="sg-join__field">
							<label for="sg-join-activity"><?php esc_html_e( 'Activity', 'stride-glide' ); ?></label>
							<select id="sg-join-activity" name="activity">
								<option><?php esc_html_e( 'Roller skating', 'stride-glide' ); ?></option>
								<option><?php esc_html_e( 'Running', 'stride-glide' ); ?></option>
								<option><?php esc_html_e( 'Both', 'stride-glide' ); ?></option>
							</select>
						</div>
						<div class="sg-join__field">
							<label for="sg-join-message"><?php esc_html_e( 'Your favourite route', 'stride-glide' ); ?></label>
							<textarea id="sg-join-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Describe the route — where it starts, surface, distance…', 'stride-glide' ); ?>"></textarea>
						</div>
						<button class="sg-btn sg-btn--gold" type="submit"><?php esc_html_e( 'Send route suggestion', 'stride-glide' ); ?></button>
						<p class="sg-join__note"><?php esc_html_e( 'Demo form — submitting prepares an email with your details.', 'stride-glide' ); ?></p>
					</form>
					<div id="sg-join-success" class="sg-join__success" hidden>
						<h3><?php esc_html_e( 'Thank you!', 'stride-glide' ); ?></h3>
						<p><?php esc_html_e( 'Your route suggestion is ready to send. Tap below to open it in your email app.', 'stride-glide' ); ?></p>
						<a id="sg-join-mailto" class="sg-btn sg-btn--gold" href="mailto:hello@strideandglide.example"><?php esc_html_e( 'Send by email', 'stride-glide' ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}
