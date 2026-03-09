<?php
/**
 * Footer template.
 *
 * @package ELB_Astroanalyses
 */
?>
<footer id="colophon" class="site-footer" role="contentinfo">
	<div class="footer-inner">
		<?php if ( has_custom_logo() ) : ?>
			<div class="footer-logo">
				<?php the_custom_logo(); ?>
			</div>
		<?php endif; ?>
		<div class="footer-legal">
			<p class="copyright">
				&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'Tous droits réservés.', 'elb-astro' ); ?> | <a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>"><?php esc_html_e( 'Mentions légales', 'elb-astro' ); ?></a>
			</p>
			<p class="credits">
				<?php esc_html_e( 'Fait par', 'elb-astro' ); ?> <a href="https://romain-ay.me" target="_blank" rel="noopener noreferrer">Romain AYME</a>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
