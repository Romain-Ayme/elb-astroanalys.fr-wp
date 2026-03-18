<?php
/**
 * Template for single post (article).
 *
 * @package ELB_Astroanalyses
 */

get_header();
?>

<main id="main" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content', 'single' );
	endwhile;
	?>
	<?php
	the_post_navigation(
		array(
			'prev_text' => '<span class="block text-xs uppercase tracking-wide text-(--color-text-dark)/70">' . esc_html__( 'Article précédent', 'elb-astro' ) . '</span><span class="mt-1 block text-base text-(--color-text-dark)">%title</span>',
			'next_text' => '<span class="block text-xs uppercase tracking-wide text-(--color-text-dark)/70">' . esc_html__( 'Article suivant', 'elb-astro' ) . '</span><span class="mt-1 block text-base text-(--color-text-dark)">%title</span>',
			'class'     => 'mx-auto mt-12 max-w-(--max-width) px-6 md:px-8',
		)
	);
	?>
</main>

<?php
get_footer();
