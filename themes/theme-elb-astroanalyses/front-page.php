<?php
/**
 * Front Page template — contenu de la page d'accueil WordPress.
 * La page définie dans Réglages → Lecture affiche ici son contenu (éditeur de bloc).
 * Pour le menu one-page : ajoutez un « Ancre HTML » sur chaque bloc section
 * (paramètres du bloc → Avancé → Ancre HTML), ex. : accueil, approche, contact.
 *
 * @package ELB_Astroanalyses
 */

get_header();
?>

<main id="main" class="site-main front-page-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<div class="front-page-content entry-content">
			<?php the_content(); ?>
		</div>

		<section id="contact" class="mx-auto max-w-(--max-width) px-6 py-12 md:px-8 md:py-16">
			<header class="mb-10">
				<h2 class="section-title section-title-dark text-3xl md:text-4xl">
					<?php esc_html_e( 'Contact', 'elb-astro' ); ?>
				</h2>
				<div class="section-title-lines" aria-hidden="true"></div>
			</header>

			<?php
			// Remplacez l'ID et le titre ci-dessous par ceux de votre formulaire CF7.
			echo do_shortcode( '[contact-form-7 id="123" title="Formulaire de contact astrologie"]' );
			?>
		</section>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
