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
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
