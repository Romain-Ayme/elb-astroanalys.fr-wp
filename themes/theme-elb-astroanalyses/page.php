<?php
/**
 * Default page template.
 *
 * @package ELB_Astroanalyses
 */

get_header();
?>

<main id="main" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'mx-auto max-w-(--max-width) px-6 py-12 md:px-8 md:py-16' ); ?>>
			<header class="mb-10">
				<?php the_title( '<h1 class="section-title section-title-dark text-4xl md:text-5xl">', '</h1>' ); ?>
				<div class="section-title-lines" aria-hidden="true"></div>
			</header>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
