<?php
/**
 * Post excerpt/card for archive and blog listing.
 *
 * @package ELB_Astroanalyses
 */

$featured = (bool) get_query_var( 'elb_blog_card_featured', false );
$has_thumb   = has_post_thumbnail();
$categories  = get_the_category();
$first_cat   = ! empty( $categories[0] ) ? $categories[0] : null;
$title_letter = function_exists( 'mb_substr' )
	? mb_strtoupper( mb_substr( (string) get_the_title(), 0, 1 ) )
	: strtoupper( substr( (string) get_the_title(), 0, 1 ) );
if ( '' === $title_letter ) {
	$title_letter = '—';
}

$li_class = 'blog-card-item';
if ( $featured ) {
	$li_class .= ' blog-card-item--featured sm:col-span-2';
}

$article_class = 'blog-card group border border-(--color-violet)/40 bg-(--color-violet) p-6 transition hover:border-(--color-violet)';
if ( $featured ) {
	$article_class .= ' blog-card--featured md:flex md:flex-row md:items-stretch md:gap-8';
}

$media_wrap = $featured
	? 'blog-card__media mb-5 shrink-0 md:mb-0 md:w-[min(42%,20rem)] lg:w-[min(40%,22rem)]'
	: 'blog-card__media mb-4';
?>
<li class="<?php echo esc_attr( $li_class ); ?>">
	<article id="post-<?php the_ID(); ?>" <?php post_class( $article_class ); ?>>
		<div class="<?php echo esc_attr( $media_wrap ); ?>">
			<?php if ( $has_thumb ) : ?>
				<a href="<?php the_permalink(); ?>" class="block overflow-hidden border border-(--color-bg)/40 bg-(--color-white)">
					<?php
					the_post_thumbnail(
						'large',
						array(
							'class' => 'aspect-video w-full object-cover transition duration-300 group-hover:scale-[1.03]',
						)
					);
					?>
				</a>
			<?php else : ?>
				<a href="<?php the_permalink(); ?>" class="blog-card-placeholder relative flex aspect-video w-full items-center justify-center overflow-hidden border border-(--color-bg)/35 bg-[linear-gradient(145deg,color-mix(in_oklab,var(--color-violet-form)_55%,var(--color-violet))_0%,var(--color-violet)_100%)] text-(--color-text-light) no-underline transition hover:brightness-110">
					<span class="font-serif text-5xl tracking-tight opacity-95 md:text-6xl" aria-hidden="true"><?php echo esc_html( $title_letter ); ?></span>
					<?php if ( $first_cat ) : ?>
						<span class="absolute bottom-3 left-3 right-3 truncate text-center text-[0.65rem] font-normal uppercase tracking-[0.12em] text-(--color-text-light)/85">
							<?php echo esc_html( $first_cat->name ); ?>
						</span>
					<?php endif; ?>
					<span class="sr-only"><?php the_title(); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<div class="blog-card__body flex min-w-0 flex-1 flex-col <?php echo $featured ? 'md:justify-center md:py-1' : ''; ?>">
			<p class="mb-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-(--color-text-light)/80">
				<?php if ( $first_cat ) : ?>
					<a class="text-(--color-text-light) no-underline hover:underline" href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>"><?php echo esc_html( $first_cat->name ); ?></a>
					<span class="text-(--color-text-light)/50" aria-hidden="true">·</span>
				<?php endif; ?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			</p>
			<?php
			the_title(
				'<h2 class="text-xl leading-snug text-(--color-text-light) md:text-2xl"><a class="no-underline hover:underline" href="' . esc_url( get_permalink() ) . '" rel="bookmark">',
				'</a></h2>'
			);
			?>
			<div class="entry-summary blog-card__summary mt-3 text-sm leading-6 text-(--color-text-light)/95">
				<?php
				if ( has_excerpt() ) {
					the_excerpt();
				} else {
					echo '<p>' . esc_html( wp_trim_words( wp_strip_all_tags( (string) get_post_field( 'post_content', get_the_ID() ) ), 26, '…' ) ) . '</p>';
				}
				?>
			</div>
			<p class="mt-5">
				<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-2 border border-(--color-violet-form) bg-(--color-violet-form) px-4 py-2 text-sm text-(--color-text-light) no-underline transition hover:bg-[color-mix(in_oklab,var(--color-violet-form)_85%,black)]">
					<?php esc_html_e( 'Lire la suite', 'elb-astro' ); ?>
					<span aria-hidden="true">→</span>
				</a>
			</p>
		</div>
	</article>
</li>
