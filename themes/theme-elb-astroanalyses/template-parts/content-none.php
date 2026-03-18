<?php
/**
 * No content template.
 *
 * @package ELB_Astroanalyses
 */

$blog_id  = (int) get_option( 'page_for_posts' );
$blog_url = $blog_id ? get_permalink( $blog_id ) : home_url( '/' );
?>
<section class="blog-none border border-(--color-violet)/30 bg-[color-mix(in_srgb,var(--color-white)_88%,transparent)] p-8 text-(--color-text-dark) md:p-10" role="status">
	<h2 class="section-title section-title-dark mb-3 text-2xl md:text-3xl"><?php esc_html_e( 'Aucun article pour le moment', 'elb-astro' ); ?></h2>
	<div class="section-title-lines max-w-xs" aria-hidden="true"></div>
	<p class="mt-6 max-w-xl text-base leading-relaxed text-(--color-text-dark)/85">
		<?php esc_html_e( 'Il n’y a pas encore de publication ici. Revenez bientôt ou parcourez l’accueil du site.', 'elb-astro' ); ?>
	</p>
	<nav class="mt-8 flex flex-wrap gap-4" aria-label="<?php esc_attr_e( 'Navigation', 'elb-astro' ); ?>">
		<a class="inline-flex items-center border border-(--color-violet) bg-(--color-violet) px-5 py-2.5 text-sm text-(--color-text-light) no-underline transition hover:bg-[color-mix(in_oklab,var(--color-violet)_85%,black)]" href="<?php echo esc_url( $blog_url ); ?>">
			<?php esc_html_e( 'Voir le blog', 'elb-astro' ); ?>
		</a>
		<a class="inline-flex items-center border border-(--color-violet)/40 bg-transparent px-5 py-2.5 text-sm text-(--color-text-dark) no-underline transition hover:border-(--color-violet) hover:bg-[color-mix(in_srgb,var(--color-white)_60%,transparent)]" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php esc_html_e( 'Accueil', 'elb-astro' ); ?>
		</a>
	</nav>
</section>
