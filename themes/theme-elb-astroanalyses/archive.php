<?php
/**
 * Template for archive (category, tag, date, author).
 *
 * @package ELB_Astroanalyses
 */

get_header();
$archive_desc = get_the_archive_description();
?>

<main id="main" class="site-main">
	<section class="mx-auto max-w-(--max-width) px-6 py-12 md:px-8 md:py-16">
		<header class="blog-page-header mb-10 md:mb-12">
			<?php the_archive_title( '<h1 class="section-title section-title-dark text-4xl md:text-5xl">', '</h1>' ); ?>
			<div class="section-title-lines" aria-hidden="true"></div>
			<?php if ( $archive_desc ) : ?>
				<div class="blog-page-intro blog-page-intro--archive mt-6 max-w-2xl text-base leading-relaxed text-(--color-text-dark)/85 md:text-lg">
					<?php echo wp_kses_post( $archive_desc ); ?>
				</div>
			<?php endif; ?>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="blog-layout">
				<div class="blog-layout__main min-w-0">
					<ul class="blog-card-grid">
						<?php
						$post_index = 0;
						while ( have_posts() ) :
							the_post();
							$is_featured = ( 0 === $post_index && ! is_paged() );
							set_query_var( 'elb_blog_card_featured', $is_featured );
							get_template_part( 'template-parts/content', 'excerpt' );
							++$post_index;
						endwhile;
						?>
					</ul>
					<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
				</div>
				<?php get_template_part( 'template-parts/blog', 'sidebar' ); ?>
			</div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</section>
</main>

<?php
get_footer();
