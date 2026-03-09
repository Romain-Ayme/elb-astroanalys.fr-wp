<?php
/**
 * Template for archive (category, tag, date, author).
 *
 * @package ELB_Astroanalyses
 */

get_header();
?>

<main id="main" class="site-main archive-main">
	<section class="archive-section front-section">
		<div class="section-inner">
			<?php the_archive_title( '<h1 class="archive-title section-title section-title-dark section-title-lines">', '</h1>' ); ?>
			<?php if ( have_posts() ) : ?>
				<ul class="post-list">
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
		</div>
	</section>
</main>

<?php
get_footer();
