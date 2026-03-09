<?php
/**
 * Template Name: Mentions légales
 * Page template for legal notice.
 *
 * @package ELB_Astroanalyses
 */

get_header();
?>

<main id="main" class="site-main page-main page-mentions-legales">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content mentions-content' ); ?>>
			<header class="entry-header">
				<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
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
