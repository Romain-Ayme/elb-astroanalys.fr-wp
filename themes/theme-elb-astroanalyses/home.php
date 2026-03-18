<?php
/**
 * Template for the blog posts index.
 *
 * @package ELB_Astroanalyses
 */

get_header();
?>

<main id="main" class="site-main">
	<section class="mx-auto max-w-(--max-width) px-6 py-12 md:px-8 md:py-16">
		<header class="blog-page-header mb-10 md:mb-12">
			<h1 class="section-title section-title-dark text-4xl md:text-5xl">
				<?php esc_html_e( 'Blog', 'elb-astro' ); ?>
			</h1>
			<div class="section-title-lines" aria-hidden="true"></div>
			<p class="blog-page-intro mt-6 max-w-2xl text-base leading-relaxed text-(--color-text-dark)/85 md:text-lg">
				<?php esc_html_e( 'Actualités, analyses et ressources autour de l’astrologie et des pratiques proposées.', 'elb-astro' ); ?>
			</p>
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
