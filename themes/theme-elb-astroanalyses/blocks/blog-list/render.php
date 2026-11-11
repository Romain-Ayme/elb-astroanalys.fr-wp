<?php
/**
 * Blog list block: main query loop as cards + pagination.
 *
 * @package ELB_Astroanalyses
 */

if ( have_posts() ) :
	?>
	<ul class="blog-card-grid">
		<?php
		$post_index = 0;
		while ( have_posts() ) :
			the_post();
			set_query_var( 'elb_blog_card_featured', ( 0 === $post_index && ! is_paged() ) );
			get_template_part( 'template-parts/content', 'excerpt' );
			++$post_index;
		endwhile;
		?>
	</ul>
	<?php
	the_posts_pagination( array( 'mid_size' => 1 ) );
else :
	get_template_part( 'template-parts/content', 'none' );
endif;
