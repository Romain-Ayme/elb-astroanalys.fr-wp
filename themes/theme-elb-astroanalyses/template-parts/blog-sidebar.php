<?php
/**
 * Sidebar for blog index and archives (recent posts + categories).
 *
 * @package ELB_Astroanalyses
 */

$recent_query = new WP_Query(
	array(
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<aside class="blog-sidebar single-sidebar" aria-label="<?php esc_attr_e( 'Blog : navigation', 'elb-astro' ); ?>">
	<section class="single-sidebar-block"><?php get_search_form(); ?></section>
	<?php if ( $recent_query->have_posts() ) : ?>
		<section class="single-sidebar-block">
			<h2 class="single-sidebar-title"><?php esc_html_e( 'Derniers articles', 'elb-astro' ); ?></h2>
			<ul class="single-sidebar-list">
				<?php
				while ( $recent_query->have_posts() ) :
					$recent_query->the_post();
					?>
					<li>
						<a href="<?php the_permalink(); ?>" class="single-sidebar-link"><?php the_title(); ?></a>
						<time class="single-sidebar-meta" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
					</li>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</ul>
		</section>
	<?php endif; ?>

	<section class="single-sidebar-block">
		<h2 class="single-sidebar-title"><?php esc_html_e( 'Catégories', 'elb-astro' ); ?></h2>
		<ul class="single-sidebar-cats">
			<?php
			wp_list_categories(
				array(
					'title_li' => '',
					'echo'     => 1,
				)
			);
			?>
		</ul>
	</section>
</aside>
