<?php
/**
 * Footer template.
 *
 * @package ELB_Astroanalys
 */
?>
<?php
$is_front_page = is_front_page();
$footer_style_attr = ' style="--color-footer-bg: var(--color-violet);"';
$footer_text_class = '';
?>
<footer id="colophon" class="bg-(--color-footer-bg)" role="contentinfo"<?php echo $footer_style_attr; ?>>
	<div class="mx-auto max-w-(--max-width) px-6 py-10 text-center text-sm md:px-8 md:py-14" style="color:var(--elb-gold-soft)">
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
			<?php
			echo wp_kses_post(
				str_replace(
					array( '{year}', '{site}' ),
					array( gmdate( 'Y' ), esc_html( get_bloginfo( 'name' ) ) ),
					get_theme_mod( 'elb_astro_footer_text', '© {year} {site}. Tous droits réservés.' )
				)
			);
			?>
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

		<?php
		$credit = get_theme_mod( 'elb_astro_footer_credit', 'Fait par <a href="https://romain-ay.me" target="_blank" rel="noopener noreferrer">Romain AYME</a>' );
		if ( '' !== trim( (string) $credit ) ) :
			?>
			<p class="mt-3 text-xs"><?php echo wp_kses_post( $credit ); ?></p>
		<?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
