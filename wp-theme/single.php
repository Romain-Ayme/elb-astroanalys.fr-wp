<?php
/**
 * Template for single post (article).
 *
 * @package ELB_Astroanalyses
 */

get_header();
?>

<main id="main" class="site-main single-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content', 'single' );
	endwhile;
	?>
	<?php
	the_post_navigation(
		array(
			'prev_text' => '<span class="nav-prev-label">' . esc_html__( 'Article précédent', 'elb-astro' ) . '</span> <span class="nav-prev-title">%title</span>',
			'next_text' => '<span class="nav-next-label">' . esc_html__( 'Article suivant', 'elb-astro' ) . '</span> <span class="nav-next-title">%title</span>',
		)
	);
	?>
</main>

<?php
get_footer();
