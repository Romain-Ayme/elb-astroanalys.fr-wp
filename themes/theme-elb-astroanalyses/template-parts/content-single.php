<?php
/**
 * Template for single post content (article + sidebar).
 *
 * @package ELB_Astroanalyses
 */
?>
<div class="single-post-layout mx-auto max-w-(--max-width) px-6 py-10 md:px-8 md:py-14">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post-main min-w-0' ); ?>>
		<header class="mb-8 md:mb-10">
			<p class="mb-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-(--color-text-dark)/70">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" class="whitespace-nowrap">
					<?php echo esc_html( get_the_date() ); ?>
				</time>
				<?php if ( has_category() ) : ?>
					<span class="single-categories">— <?php the_category( ', ' ); ?></span>
				<?php endif; ?>
			</p>
			<?php the_title( '<h1 class="text-3xl md:text-5xl tracking-tight">', '</h1>' ); ?>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="single-featured-image mb-8 overflow-hidden border border-(--color-violet)/20 bg-(--color-white) md:mb-10">
				<?php
				the_post_thumbnail(
					'large',
					array(
						'class' => 'max-h-[min(28rem,55vh)] w-full object-cover object-center',
					)
				);
				?>
			</figure>
		<?php endif; ?>
		<div class="entry-content single-article-content">
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<div class="page-links mt-10 text-sm">' . esc_html__( 'Pages :', 'elb-astro' ),
					'after'  => '</div>',
				)
			);
			?>
		<?php if ( has_tag() ) : ?>
			<p class="elb-tags"><?php the_tags( "", " ", "" ); ?></p>
		<?php endif; ?>
		</div>
	</article>

	<aside class="single-sidebar" aria-label="<?php esc_attr_e( 'À propos du blog', 'elb-astro' ); ?>">
		<section class="single-sidebar-block"><?php get_search_form(); ?></section>
		<?php
		$recent_query = new WP_Query(
			array(
				'posts_per_page'      => 5,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $recent_query->have_posts() ) :
			?>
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
			<?php
		endif;
		?>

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
</div>
