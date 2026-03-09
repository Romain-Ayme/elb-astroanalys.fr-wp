<?php
/**
 * Header template.
 *
 * @package ELB_Astroanalyses
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header" role="banner">
	<div class="header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-branding" aria-label="<?php esc_attr_e( 'Accueil', 'elb-astro' ); ?>">
			<?php
			$custom_logo_id = get_theme_mod( 'custom_logo' );
			if ( $custom_logo_id ) :
				$logo_alt = get_post_meta( $custom_logo_id, '_wp_attachment_image_alt', true ) ?: get_bloginfo( 'name' );
				?>
				<span class="site-branding__logo" aria-hidden="true">
					<?php
					echo wp_get_attachment_image(
						$custom_logo_id,
						'medium',
						false,
						array(
							'class'   => 'site-branding__logo-img',
							'alt'     => esc_attr( $logo_alt ),
							'loading' => 'eager',
							'decoding'=> 'async',
						)
					);
					?>
				</span>
			<?php endif; ?>
			<span class="site-branding__title site-title"><?php bloginfo( 'name' ); ?></span>
		</a>
		<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Menu principal', 'elb-astro' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'nav-menu',
					'container'      => false,
					'fallback_cb'    => 'elb_astro_fallback_menu',
				)
			);
			?>
		</nav>
		<button type="button" class="menu-toggle" aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'elb-astro' ); ?>">
			<span class="menu-toggle-bar"></span>
			<span class="menu-toggle-bar"></span>
			<span class="menu-toggle-bar"></span>
		</button>
	</div>
	<div id="mobile-menu" class="mobile-menu" aria-hidden="true">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'menu_id'        => 'mobile-menu-list',
				'menu_class'     => 'mobile-nav-menu',
				'container'      => false,
				'fallback_cb'    => 'elb_astro_fallback_menu',
			)
		);
		?>
	</div>
</header>
