<?php
/**
 * Post excerpt/card for archive and blog listing.
 *
 * @package ELB_Astroanalyses
 */
?>
<li>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'group rounded-3xl border border-white/25 bg-white/15 p-6 shadow-sm backdrop-blur transition hover:bg-white/25' ); ?>>
		<header class="flex flex-col gap-2">
			<?php the_title( '<h2 class="text-xl leading-snug text-(--color-text-dark)"><a class="no-underline hover:underline" href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
			<time class="text-xs text-(--color-text-dark)/70" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</header>
		<?php if ( has_excerpt() ) : ?>
			<div class="entry-summary mt-4 text-sm leading-6 text-(--color-text-dark)/90">
				<?php the_excerpt(); ?>
			</div>
		<?php endif; ?>
		<p class="mt-5">
			<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-2 rounded-full bg-(--color-violet) px-4 py-2 text-sm text-(--color-text-light) no-underline transition hover:bg-[color-mix(in_oklab,var(--color-violet)_85%,black)]">
				<?php esc_html_e( 'Lire la suite', 'elb-astro' ); ?>
				<span aria-hidden="true">→</span>
			</a>
		</p>
	</article>
</li>
