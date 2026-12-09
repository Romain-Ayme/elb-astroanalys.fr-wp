<?php
/**
 * Page introuvable.
 *
 * @package ELB_Astroanalyses
 */

get_header();
$blog_id  = (int) get_option( 'page_for_posts' );
$blog_url = $blog_id ? get_permalink( $blog_id ) : home_url( '/' );
?>

<main id="main" class="site-main">
	<section class="mx-auto max-w-(--max-width) px-6 py-12 md:px-8 md:py-16">
		<header class="blog-page-header mb-10">
			<h1 class="section-title section-title-dark text-4xl md:text-5xl"><?php esc_html_e( 'Page introuvable', 'elb-astro' ); ?></h1>
			<div class="section-title-lines" aria-hidden="true"></div>
			<p class="mt-6 max-w-2xl"><?php esc_html_e( 'Cette page n’existe pas ou a été déplacée. Essayez une recherche ou retournez à l’accueil.', 'elb-astro' ); ?></p>
		</header>
		<div class="max-w-xl"><?php get_search_form(); ?></div>
		<p class="mt-8 flex flex-wrap gap-4">
			<a class="elb-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Accueil', 'elb-astro' ); ?></a>
			<a class="elb-btn" href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'Voir le blog', 'elb-astro' ); ?></a>
		</p>
	</section>
</main>

<?php
get_footer();
