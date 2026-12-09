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
	<div class="mx-auto max-w-(--max-width) px-6 md:px-8"><?php comments_template(); ?></div>
	<?php
	$icon_prev = '<svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>';
	$icon_next = '<svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>';
	?>
	<div class="post-nav-wrap mx-auto max-w-(--max-width) px-6 md:px-8">
	<?php
	the_post_navigation(
		array(
			'prev_text' => '<span class="post-nav-card__layout post-nav-card__layout--prev"><span class="post-nav-card__icon" aria-hidden="true">' . $icon_prev . '</span><span class="post-nav-card__copy"><span class="post-nav-card__label">' . esc_html__( 'Article précédent', 'elb-astro' ) . '</span><span class="post-nav-card__title">%title</span></span></span>',
			'next_text' => '<span class="post-nav-card__layout post-nav-card__layout--next"><span class="post-nav-card__icon" aria-hidden="true">' . $icon_next . '</span><span class="post-nav-card__copy"><span class="post-nav-card__label">' . esc_html__( 'Article suivant', 'elb-astro' ) . '</span><span class="post-nav-card__title">%title</span></span></span>',
			'class'     => 'post-nav post-nav-section mt-0 max-w-none px-0',
		)
	);
	?>
	</div>
</main>

<?php
get_footer();
