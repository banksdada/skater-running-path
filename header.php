<?php
/**
 * Stride & Glide — header.php
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="sg-navbar" role="banner">
	<div class="sg-container" style="display:flex;align-items:center;justify-content:space-between;height:100%;width:100%;">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sg-navbar__logo" aria-label="Home"><?php bloginfo( 'name' ); ?></a>
		<button class="sg-navbar__toggle" aria-label="Toggle navigation">&#9776;</button>
		<nav role="navigation">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'sg-navbar__menu',
				'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
				'link_class'     => 'sg-navbar__link',
				'fallback_cb'    => '__return_empty_string',
			) );
			?>
		</nav>
		<a href="#join" class="sg-navbar__cta"><?php _e( 'Plan a Route', 'stride-glide' ); ?></a>
	</div>
</header>
