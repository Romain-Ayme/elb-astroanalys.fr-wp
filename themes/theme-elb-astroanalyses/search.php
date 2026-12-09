<?php
/**
 * Résultats de recherche (articles du blog).
 *
 * @package ELB_Astroanalyses
 */

get_header();
?>

<main id="main" class="site-main">
	<section class="mx-auto max-w-(--max-width) px-6 py-12 md:px-8 md:py-16">
		<header class="blog-page-header mb-10 md:mb-12">
			<h1 class="section-title section-title-dark text-4xl md:text-5xl">
				<?php
				/* translators: %s: search terms */
				printf( esc_html__( 'Recherche : %s', 'elb-astro' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
				?>
			</h1>
			<div class="section-title-lines" aria-hidden="true"></div>
			<div class="mt-6 max-w-xl"><?php get_search_form(); ?></div>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="blog-layout">
				<div class="blog-layout__main min-w-0">
					<ul class="blog-card-grid">
						<?php
						while ( have_posts() ) :
							the_post();
							set_query_var( 'elb_blog_card_featured', false );
							get_template_part( 'template-parts/content', 'excerpt' );
						endwhile;
						?>
					</ul>
					<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
				</div>
				<?php get_template_part( 'template-parts/blog', 'sidebar' ); ?>
			</div>
		<?php else : ?>
			<section class="blog-none border p-8" role="status">
				<h2 class="text-2xl"><?php esc_html_e( 'Aucun résultat', 'elb-astro' ); ?></h2>
				<p class="mt-4"><?php esc_html_e( 'Aucun article ne correspond à votre recherche. Essayez d’autres mots-clés.', 'elb-astro' ); ?></p>
			</section>
		<?php endif; ?>
	</section>
</main>

<?php
get_footer();
