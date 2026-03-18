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

<header id="masthead" class="sticky top-0 z-50 h-24 bg-(--color-violet) shadow-[0_2px_8px_rgba(0,0,0,0.15)]" role="banner">
	<div class="mx-auto flex h-full w-full max-w-(--max-width) items-center justify-between px-6 md:px-8">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-4 text-(--color-text-light) no-underline hover:opacity-90 hover:no-underline" aria-label="<?php esc_attr_e( 'Accueil', 'elb-astro' ); ?>">
			<?php
			$custom_logo_id = get_theme_mod( 'custom_logo' );
			if ( $custom_logo_id ) :
				$logo_alt = get_post_meta( $custom_logo_id, '_wp_attachment_image_alt', true ) ?: get_bloginfo( 'name' );
				?>
				<span class="flex items-center shrink-0" aria-hidden="true">
					<?php
					echo wp_get_attachment_image(
						$custom_logo_id,
						'medium',
						false,
						array(
							'class'   => 'block max-h-16 w-auto object-contain',
							'alt'     => esc_attr( $logo_alt ),
							'loading' => 'eager',
							'decoding'=> 'async',
						)
					);
					?>
				</span>
			<?php endif; ?>
			<span class="whitespace-nowrap font-normal uppercase tracking-wide text-(--color-bg) [font-family:var(--font-main)]"><?php bloginfo( 'name' ); ?></span>
		</a>
		<nav id="site-navigation" class="hidden md:flex" role="navigation" aria-label="<?php esc_attr_e( 'Menu principal', 'elb-astro' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'flex items-center gap-8 whitespace-nowrap text-sm text-(--color-text-light)',
					'container'      => false,
					'fallback_cb'    => 'elb_astro_fallback_menu',
				)
			);
			?>
		</nav>
		<button type="button" class="menu-toggle inline-flex items-center justify-center rounded-full p-3 text-(--color-text-light) hover:bg-white/10 md:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'elb-astro' ); ?>">
			<span class="sr-only"><?php esc_html_e( 'Ouvrir le menu', 'elb-astro' ); ?></span>
			<span class="block h-0.5 w-6 bg-current"></span>
			<span class="mx-0 my-1.5 block h-0.5 w-6 bg-current"></span>
			<span class="block h-0.5 w-6 bg-current"></span>
		</button>
	</div>
	<div id="mobile-menu" class="hidden border-t border-white/15 bg-(--color-violet) px-6 py-4 md:hidden" aria-hidden="true">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'menu_id'        => 'mobile-menu-list',
				'menu_class'     => 'grid gap-2 text-lg text-(--color-text-light)',
				'container'      => false,
				'fallback_cb'    => 'elb_astro_fallback_menu',
			)
		);
		?>
	</div>
</header>
