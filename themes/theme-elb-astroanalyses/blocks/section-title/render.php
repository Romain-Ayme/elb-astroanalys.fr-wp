<?php
/**
 * Server-side rendering for dynamic block "elb/section-title".
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$attributes = isset( $attributes ) && is_array( $attributes ) ? $attributes : array();
$block      = isset( $block ) && $block instanceof WP_Block ? $block : null;

$title   = isset( $attributes['title'] ) ? trim( wp_strip_all_tags( (string) $attributes['title'] ) ) : '';
$variant = isset( $attributes['variant'] ) ? (string) $attributes['variant'] : 'dark';
$lines   = isset( $attributes['lines'] ) ? (bool) $attributes['lines'] : true;
$tagName = isset( $attributes['tagName'] ) ? (string) $attributes['tagName'] : 'h2';

if ( ! in_array( $variant, array( 'light', 'dark' ), true ) ) {
	$variant = 'dark';
}
if ( ! in_array( $tagName, array( 'h2', 'h3', 'h4' ), true ) ) {
	$tagName = 'h2';
}

$anchor_raw = isset( $attributes['anchor'] ) ? trim( (string) $attributes['anchor'] ) : '';
$anchor_id  = $anchor_raw !== '' ? sanitize_title( $anchor_raw ) : '';

if ( $title === '' && $anchor_id === '' ) {
	return;
}

$wrapper_classes = 'section-title-sides scroll-mt-24';
if ( $title === '' ) {
	$wrapper_classes .= ' elb-section-title-anchor-only';
}

$wrapper_args = array( 'class' => $wrapper_classes );
if ( $anchor_id !== '' ) {
	$wrapper_args['id'] = $anchor_id;
}

$wrapper_attrs = '';
if ( function_exists( 'get_block_wrapper_attributes' ) ) {
	$wrapper_attrs = get_block_wrapper_attributes( $wrapper_args, $block );
} else {
	$wrapper_attrs = 'class="' . esc_attr( $wrapper_classes . ' wp-block-elb-section-title' ) . '"';
	if ( $anchor_id !== '' ) {
		$wrapper_attrs .= ' id="' . esc_attr( $anchor_id ) . '"';
	}
}

if ( $title === '' ) {
	echo '<div ' . $wrapper_attrs . '></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$tag = tag_escape( $tagName );

// Couleur de texte native (supports.color.text) : posée sur le conteneur par
// get_block_wrapper_attributes ; elle remplace alors la couleur de la variante.
$has_native_text = ! empty( $attributes['textColor'] ) || ! empty( $attributes['style']['color']['text'] );

$title_class = 'section-title' . ( $has_native_text ? '' : ' section-title-' . $variant ) . ' text-2xl md:text-4xl font-bold uppercase whitespace-nowrap';

$line_markup = $lines ? '<div class="section-title-sides-line" aria-hidden="true"></div>' : '';

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
printf(
	'<div %1$s>%2$s<%3$s class="%4$s">%5$s</%3$s>%2$s</div>',
	$wrapper_attrs,
	$line_markup,
	$tag,
	esc_attr( $title_class ),
	esc_html( $title )
);
