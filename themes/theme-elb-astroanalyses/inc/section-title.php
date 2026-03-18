<?php
/**
 * Helper titre de section — style du thème (usage dans les templates).
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Affiche le markup d'un titre de section (style du thème).
 *
 * @param string $title   Texte du titre.
 * @param array  $args    {
 *     Options d'affichage.
 *     @type string $variant  'light' | 'dark' — couleur du texte (défaut: 'dark').
 *     @type bool   $lines    Afficher les lignes décoratives en dessous (défaut: true).
 *     @type string $tag      Balise HTML (défaut: 'h2').
 * }
 * @return string HTML du titre de section.
 */
function elb_astro_section_title( $title, $args = array() ) {
	$title = trim( (string) $title );
	if ( $title === '' ) {
		return '';
	}

	$defaults = array(
		'variant' => 'dark',
		'lines'   => true,
		'tag'     => 'h2',
	);
	$args     = wp_parse_args( $args, $defaults );

	$variant = in_array( $args['variant'], array( 'light', 'dark' ), true ) ? $args['variant'] : 'dark';
	$tag     = tag_escape( $args['tag'] );
	$class   = 'section-title section-title-' . $variant;

	$html = sprintf(
		'<%1$s class="%2$s">%3$s</%1$s>',
		$tag,
		esc_attr( $class ),
		esc_html( $title )
	);

	if ( ! empty( $args['lines'] ) ) {
		$html .= "\n" . '<div class="section-title-lines" aria-hidden="true"></div>';
	}

	return $html;
}
