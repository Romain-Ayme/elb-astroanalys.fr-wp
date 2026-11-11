<?php
/**
 * Section : fond pleine largeur + titre stylé + contenu (InnerBlocks).
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$attributes = isset( $attributes ) && is_array( $attributes ) ? $attributes : array();
$block      = isset( $block ) && $block instanceof WP_Block ? $block : null;
$content    = isset( $content ) ? (string) $content : '';

// Anciens attributs hex (contenu pas encore réécrit) : normalement déjà migrés par le
// filtre render_block_data (inc/section-migration.php) ; filet de sécurité ici.
if ( function_exists( 'elb_astro_migrate_section_attrs' ) && elb_astro_section_has_legacy_attrs( $attributes ) ) {
	$attributes = elb_astro_migrate_section_attrs( $attributes );
}

$title   = isset( $attributes['title'] ) ? trim( wp_strip_all_tags( (string) $attributes['title'] ) ) : '';
$variant = isset( $attributes['variant'] ) ? (string) $attributes['variant'] : 'dark';
$lines   = isset( $attributes['lines'] ) ? (bool) $attributes['lines'] : true;
$tagName = isset( $attributes['tagName'] ) ? (string) $attributes['tagName'] : 'h2';
$anchor_raw = isset( $attributes['anchor'] ) ? trim( (string) $attributes['anchor'] ) : '';
$anchor_id  = $anchor_raw !== '' ? sanitize_title( $anchor_raw ) : '';

if ( ! in_array( $variant, array( 'light', 'dark' ), true ) ) {
	$variant = 'dark';
}
if ( ! in_array( $tagName, array( 'h2', 'h3', 'h4' ), true ) ) {
	$tagName = 'h2';
}

/**
 * Couleur pour CSS : slug de palette → var(--wp--preset--color--slug) ; sinon hex validé ; sinon ''.
 */
$elb_section_color = static function ( $slug, $custom ) {
	$slug = trim( (string) $slug );
	if ( $slug !== '' && preg_match( '/^[a-z0-9-]+$/', $slug ) ) {
		return 'var(--wp--preset--color--' . $slug . ')';
	}
	return elb_astro_sanitize_hex_color( $custom );
};

$title_bg   = $elb_section_color(
	isset( $attributes['titleBandColor'] ) ? $attributes['titleBandColor'] : '',
	isset( $attributes['customTitleBandColor'] ) ? $attributes['customTitleBandColor'] : ''
);
$title_tx   = $elb_section_color(
	isset( $attributes['titleColor'] ) ? $attributes['titleColor'] : '',
	isset( $attributes['customTitleColor'] ) ? $attributes['customTitleColor'] : ''
);
// Couleur de texte native (supports.color.text, sérialisation désactivée) : appliquée au corps.
$content_tx = $elb_section_color(
	isset( $attributes['textColor'] ) ? $attributes['textColor'] : '',
	isset( $attributes['style']['color']['text'] ) ? $attributes['style']['color']['text'] : ''
);

$section_classes = 'elb-section elb-section--bleed scroll-mt-24';
if ( function_exists( 'get_block_wrapper_attributes' ) ) {
	$wrapper_args = array( 'class' => $section_classes );
	if ( $anchor_id !== '' ) {
		// Permet aux ancres du menu (#accueil, #contact, etc.) de fonctionner.
		$wrapper_args['id'] = $anchor_id;
	}
	$wrapper_attrs = get_block_wrapper_attributes( $wrapper_args, $block );
} else {
	$wrapper_attrs = 'class="' . esc_attr( $section_classes . ' wp-block-elb-section' ) . '"';
	if ( $anchor_id !== '' ) {
		$wrapper_attrs .= ' id="' . esc_attr( $anchor_id ) . '"';
	}
}

$title_row = '';
if ( $title !== '' ) {
	$tag = tag_escape( $tagName );

	$wrap   = array( 'elb-section__title-wrap' );
	$styles = array();

	if ( $lines ) {
		$wrap[] = 'section-title-sides';
	}

	$use_title_band = ( $title_bg !== '' );

	if ( $use_title_band ) {
		// Fond sur toute la largeur : géré par .elb-section__title-band ; ici seulement la couleur du texte.
		if ( $title_tx !== '' ) {
			$styles[] = 'color:' . $title_tx;
		} else {
			$wrap[] = 'section-title-' . $variant;
		}
	} else {
		$wrap[] = 'mb-8';
		if ( $title_tx !== '' ) {
			$styles[] = 'color:' . $title_tx;
		} else {
			$wrap[] = 'section-title-' . $variant;
		}
	}

	$h_class = 'section-title text-2xl md:text-4xl font-bold uppercase whitespace-nowrap';
	if ( $title_tx === '' ) {
		$h_class .= ' section-title-' . $variant;
	}

	$style_attr = $styles !== array()
		? ' style="' . esc_attr( implode( ';', $styles ) ) . '"'
		: '';

	$line  = '<div class="section-title-sides-line" aria-hidden="true"></div>';
	$left  = $lines ? $line : '';
	$right = $lines ? $line : '';

	$title_row = sprintf(
		'<div class="%s"%s>%s<%s class="%s">%s</%s>%s</div>',
		esc_attr( implode( ' ', $wrap ) ),
		$style_attr,
		$left,
		$tag,
		esc_attr( $h_class ),
		esc_html( $title ),
		$tag,
		$right
	);
}

$body_class = 'elb-section__body';
if ( $content_tx !== '' ) {
	$body_class .= ' elb-section__body--custom-text';
}
$body_style = $content_tx !== '' ? ' style="color:' . esc_attr( $content_tx ) . '"' : '';

$out = '';

if ( $title !== '' && $title_bg !== '' ) {
	$out .= '<div class="elb-section__title-band" style="background-color:' . esc_attr( $title_bg ) . '">';
	$out .= '<div class="elb-section__title-band-inner mx-auto max-w-(--max-width) px-6 py-6 md:px-8 md:py-8">';
	$out .= $title_row;
	$out .= '</div></div>';
	$out .= '<div class="elb-section__container mx-auto max-w-(--max-width) px-6 py-6 md:px-8 md:py-8">';
	$out .= '<div class="' . esc_attr( $body_class ) . '"' . $body_style . '>' . $content . '</div></div>';
} else {
	$out .= '<div class="elb-section__container mx-auto max-w-(--max-width) px-6 py-6 md:px-8 md:py-8">';
	$out .= $title_row;
	$out .= '<div class="' . esc_attr( $body_class ) . '"' . $body_style . '>' . $content . '</div></div>';
}

echo '<section ' . $wrapper_attrs . '>' . $out . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés par get_block_wrapper_attributes, contenu des blocs internes.
