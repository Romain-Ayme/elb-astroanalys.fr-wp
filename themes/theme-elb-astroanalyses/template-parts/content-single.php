<?php
/**
 * Template for single post content.
 *
 * @package ELB_Astroanalyses
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mx-auto max-w-(--max-width) px-6 py-12 md:px-8 md:py-16' ); ?>>
	<header class="mb-8">
		<p class="mb-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-(--color-text-dark)/70">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" class="whitespace-nowrap">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
			<?php if ( has_category() ) : ?>
				<span class="single-categories">— <?php the_category( ', ' ); ?></span>
			<?php endif; ?>
		</p>
		<?php the_title( '<h1 class="text-3xl md:text-5xl tracking-tight">', '</h1>' ); ?>
	</header>
	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<div class="page-links mt-10 text-sm">' . esc_html__( 'Pages :', 'elb-astro' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>
</article>
