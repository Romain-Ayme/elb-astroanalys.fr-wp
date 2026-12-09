<?php
/**
 * Footer template.
 *
 * @package ELB_Astroanalyses
 */
?>
<?php
$theme       = wp_get_theme();
$author_name = $theme->get( 'Author' );
$author_url  = $theme->get( 'AuthorURI' );

$is_front_page = is_front_page();
$footer_style_attr = $is_front_page ? ' style="--color-footer-bg: var(--color-bg);"' : '';
$footer_text_class = $is_front_page ? 'text-(--color-text-dark)' : 'text-[#c2a55a]';
?>
<footer id="colophon" class="mt-16 bg-(--color-footer-bg)" role="contentinfo"<?php echo $footer_style_attr; ?>>
	<div class="mx-auto max-w-(--max-width) px-6 py-10 text-center text-sm <?php echo esc_attr( $footer_text_class ); ?> md:px-8 md:py-14">
		<div class="flex items-center justify-center">
			<?php if ( has_custom_logo() ) : ?>
				<div class="max-w-36 md:max-w-40">
					<?php the_custom_logo(); ?>
				</div>
			<?php else : ?>
				<p class="text-xl font-normal tracking-wide uppercase" style="font-family: var(--font-main);">
					<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
				</p>
			<?php endif; ?>
		</div>

		<p class="mt-4 leading-relaxed">
			&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'Tous droits réservés.', 'elb-astro' ); ?>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				| <nav class="inline" aria-label="<?php esc_attr_e( 'Mentions légales et liens du pied de page', 'elb-astro' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'menu_class'     => 'inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1',
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php else : ?>
				| <a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>"><?php esc_html_e( 'Mentions légales', 'elb-astro' ); ?></a>
			<?php endif; ?>
		</p>

		<p class="mt-3 text-xs">
			<?php esc_html_e( 'Fait par', 'elb-astro' ); ?>
			<?php if ( $author_name && $author_url ) : ?>
				<a href="<?php echo esc_url( $author_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $author_name ); ?></a>
			<?php elseif ( $author_name ) : ?>
				<?php echo esc_html( $author_name ); ?>
			<?php else : ?>
				<a href="https://romain-ay.me" target="_blank" rel="noopener noreferrer">Romain AYME</a>
			<?php endif; ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
