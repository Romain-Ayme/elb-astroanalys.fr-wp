<?php
/**
 * Template for archive (category, tag, date, author).
 *
 * @package ELB_Astroanalyses
 */

get_header();
?>

<main id="main" class="site-main">
	<section class="mx-auto max-w-(--max-width) px-6 py-12 md:px-8 md:py-16">
		<header class="mb-10">
			<?php the_archive_title( '<h1 class="section-title section-title-dark text-4xl md:text-5xl">', '</h1>' ); ?>
			<div class="section-title-lines" aria-hidden="true"></div>
		</header>
			<?php if ( have_posts() ) : ?>
				<ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'excerpt' );
					endwhile;
					?>
				</ul>
				<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
	</section>
</main>

<?php
get_footer();
