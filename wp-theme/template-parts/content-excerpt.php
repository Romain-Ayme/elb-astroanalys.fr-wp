<?php
/**
 * Post excerpt/card for archive and blog listing.
 *
 * @package ELB_Astroanalyses
 */
?>
<li class="post-card">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card-inner' ); ?>>
		<header class="post-card-header">
			<?php the_title( '<h2 class="post-card-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
			<time class="post-card-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</header>
		<?php if ( has_excerpt() ) : ?>
			<div class="post-card-excerpt entry-summary">
				<?php the_excerpt(); ?>
			</div>
		<?php endif; ?>
		<p class="post-card-link">
			<a href="<?php the_permalink(); ?>" class="post-card-more">
				<?php esc_html_e( 'Lire la suite', 'elb-astro' ); ?>
			</a>
		</p>
	</article>
</li>
