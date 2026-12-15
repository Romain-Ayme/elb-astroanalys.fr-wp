<?php
/**
 * Commentaires (affichés seulement si ouverts ou existants).
 *
 * @package ELB_Astroanalys
 */

if ( ! elb_astro_comments_enabled() || post_password_required() || ( ! have_comments() && ! comments_open() ) ) {
	return;
}
?>
<section id="comments" class="elb-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="elb-comments__title">
			<?php
			/* translators: %s: comments count */
			printf( esc_html( _n( '%s commentaire', '%s commentaires', get_comments_number(), 'elb-astro' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="elb-comments__list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php
	if ( ! comments_open() && have_comments() ) {
		echo '<p>' . esc_html__( 'Les commentaires sont fermés.', 'elb-astro' ) . '</p>';
	}
	comment_form();
	?>
</section>
