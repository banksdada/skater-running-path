<?php
/**
 * Stride & Glide — footer.php
 */

$accent = get_theme_mod( 'stride_glide_accent_color', '#0891b2' );
?>
<footer class="sg-footer" role="contentinfo">
	<div class="sg-container">
		<div class="sg-footer__grid">
			<div class="sg-footer__col">
				<h4><?php bloginfo( 'name' ); ?></h4>
				<ul>
					<li><a href="#home"><?php _e( 'Home', 'stride-glide' ); ?></a></li>
					<li><a href="#skating"><?php _e( 'Skating', 'stride-glide' ); ?></a></li>
					<li><a href="#routes"><?php _e( 'Routes', 'stride-glide' ); ?></a></li>
					<li><a href="#stats"><?php _e( 'Stats', 'stride-glide' ); ?></a></li>
				</ul>
			</div>
			<div class="sg-footer__col">
				<h4><?php _e( 'Community', 'stride-glide' ); ?></h4>
				<ul>
					<li><a href="#join"><?php _e( 'Plan a route', 'stride-glide' ); ?></a></li>
					<li><a href="#"><?php _e( 'Route safety resources', 'stride-glide' ); ?></a></li>
					<li><a href="#"><?php _e( 'Safety guidelines', 'stride-glide' ); ?></a></li>
					<li><a href="#"><?php _e( 'Route library', 'stride-glide' ); ?></a></li>
				</ul>
			</div>
			<div class="sg-footer__col">
				<h4><?php _e( 'Connect', 'stride-glide' ); ?></h4>
				<ul>
					<li><a href="mailto:hello@strideandglide.example"><?php _e( 'hello@strideandglide.example', 'stride-glide' ); ?></a></li>
					<li><a href="tel:02012345678">020 1234 5678</a></li>
					<li><a href="#">Instagram</a></li>
					<li><a href="#">Facebook</a></li>
				</ul>
			</div>
		</div>
		<div class="sg-footer__bottom">
			<p><?php printf( __( '&copy; %d Stride & Glide Active Routes. All rights reserved.', 'stride-glide' ), date( 'Y' ) ); ?></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
