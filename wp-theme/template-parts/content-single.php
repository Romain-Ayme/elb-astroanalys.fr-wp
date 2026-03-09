<?php
/**
 * Template for single post content.
 *
 * @package ELB_Astroanalyses
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-content' ); ?>>
	<header class="entry-header">
		<p class="single-meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
			<?php if ( has_category() ) : ?>
				<span class="single-categories"> — <?php the_category( ', ' ); ?></span>
			<?php endif; ?>
		</p>
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header>
	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages :', 'elb-astro' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>
</article>
