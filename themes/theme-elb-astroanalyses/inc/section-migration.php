<?php
/**
 * Migration des anciens attributs de couleur hex du bloc « Section » (elb/section)
 * vers les slugs de la palette du thème.
 *
 * Anciens attributs                → nouveaux
 * - titleBgColor (hex)             → titleBandColor (slug) | customTitleBandColor (hex)
 * - titleTextColor (hex)           → titleColor (slug)     | customTitleColor (hex)
 * - contentTextColor (hex)         → textColor (slug)      | style.color.text (hex)
 * - style.color.background (hex)   → backgroundColor (slug) si la valeur est dans la palette
 *
 * La correspondance hex → slug est construite depuis la palette du fichier theme.json
 * (origine « theme », sans les personnalisations de l'éditeur de site) : un ancien
 * #3a2750 devient « violet » même si Elisabeth a changé la couleur « violet » depuis.
 *
 * Doublons : #999449 est à la fois « fond » et « texte-clair ». Le PREMIER slug dans
 * l'ordre de la palette l'emporte (ici « fond ») — rendu identique dans tous les cas.
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normalise une couleur hex (#rgb, #rrggbb, #rrggbbaa) en minuscules ; '' si invalide.
 *
 * @param mixed $color Valeur brute.
 * @return string
 */
function elb_astro_sanitize_hex_color( $color ) {
	$color = trim( (string) $color );
	if ( $color !== '' && preg_match( '/^#([0-9A-Fa-f]{3}|[0-9A-Fa-f]{6}|[0-9A-Fa-f]{8})$/', $color ) ) {
		return strtolower( $color );
	}
	return '';
}

/**
 * Palette du thème telle que déclarée dans theme.json (ordre conservé).
 *
 * @return array<int, array{slug:string, color:string}>
 */
function elb_astro_theme_palette() {
	static $palette = null;
	if ( null !== $palette ) {
		return $palette;
	}

	$palette  = array();
	$settings = array();
	if ( class_exists( 'WP_Theme_JSON_Resolver' ) ) {
		$settings = WP_Theme_JSON_Resolver::get_theme_data( array(), array( 'with_supports' => false ) )->get_settings();
	}
	$raw = isset( $settings['color']['palette'] ) ? $settings['color']['palette'] : array();
	// Selon le contexte, les préréglages sont indexés par origine (« theme ») ou non.
	if ( isset( $raw['theme'] ) && is_array( $raw['theme'] ) ) {
		$raw = $raw['theme'];
	}

	if ( is_array( $raw ) ) {
		foreach ( $raw as $entry ) {
			if ( ! is_array( $entry ) || empty( $entry['slug'] ) || empty( $entry['color'] ) ) {
				continue;
			}
			$hex = elb_astro_sanitize_hex_color( $entry['color'] );
			if ( $hex === '' ) {
				continue;
			}
			$palette[] = array(
				'slug'  => (string) $entry['slug'],
				'color' => $hex,
			);
		}
	}
	return $palette;
}

/**
 * Carte hex (minuscules) → slug ; premier slug de la palette en cas de doublon.
 *
 * @return array<string, string>
 */
function elb_astro_palette_hex_to_slug_map() {
	$map = array();
	foreach ( elb_astro_theme_palette() as $entry ) {
		if ( ! isset( $map[ $entry['color'] ] ) ) {
			$map[ $entry['color'] ] = $entry['slug'];
		}
	}
	return $map;
}

/**
 * Indique si des attributs contiennent encore les anciennes clés hex.
 *
 * @param array $attrs Attributs du bloc.
 * @return bool
 */
function elb_astro_section_has_legacy_attrs( array $attrs ) {
	foreach ( array( 'titleBgColor', 'titleTextColor', 'contentTextColor' ) as $key ) {
		if ( array_key_exists( $key, $attrs ) ) {
			return true;
		}
	}
	if ( isset( $attrs['style']['color']['background'] ) && empty( $attrs['backgroundColor'] ) ) {
		$hex = elb_astro_sanitize_hex_color( $attrs['style']['color']['background'] );
		$map = elb_astro_palette_hex_to_slug_map();
		return $hex !== '' && isset( $map[ $hex ] );
	}
	return false;
}

/**
 * Convertit les anciens attributs hex de elb/section vers les attributs palette.
 * Idempotente ; ne touche pas aux autres clés.
 *
 * @param array $attrs Attributs du bloc.
 * @return array
 */
function elb_astro_migrate_section_attrs( array $attrs ) {
	$map = elb_astro_palette_hex_to_slug_map();

	$pairs = array(
		// ancienne clé => array( attribut slug, attribut hex de repli ).
		'titleBgColor'   => array( 'titleBandColor', 'customTitleBandColor' ),
		'titleTextColor' => array( 'titleColor', 'customTitleColor' ),
	);
	foreach ( $pairs as $old => $targets ) {
		if ( ! array_key_exists( $old, $attrs ) ) {
			continue;
		}
		$hex = elb_astro_sanitize_hex_color( $attrs[ $old ] );
		unset( $attrs[ $old ] );
		if ( $hex === '' ) {
			continue;
		}
		if ( isset( $map[ $hex ] ) ) {
			$attrs[ $targets[0] ] = $map[ $hex ];
		} else {
			$attrs[ $targets[1] ] = $hex;
		}
	}

	if ( array_key_exists( 'contentTextColor', $attrs ) ) {
		$hex = elb_astro_sanitize_hex_color( $attrs['contentTextColor'] );
		unset( $attrs['contentTextColor'] );
		if ( $hex !== '' ) {
			if ( isset( $map[ $hex ] ) ) {
				$attrs['textColor'] = $map[ $hex ];
			} else {
				if ( ! isset( $attrs['style'] ) || ! is_array( $attrs['style'] ) ) {
					$attrs['style'] = array();
				}
				if ( ! isset( $attrs['style']['color'] ) || ! is_array( $attrs['style']['color'] ) ) {
					$attrs['style']['color'] = array();
				}
				$attrs['style']['color']['text'] = $hex;
			}
		}
	}

	// Fond natif enregistré en hex : passer au slug pour suivre la palette.
	if ( isset( $attrs['style']['color']['background'] ) && empty( $attrs['backgroundColor'] ) ) {
		$hex = elb_astro_sanitize_hex_color( $attrs['style']['color']['background'] );
		if ( $hex !== '' && isset( $map[ $hex ] ) ) {
			$attrs['backgroundColor'] = $map[ $hex ];
			unset( $attrs['style']['color']['background'] );
			if ( array() === $attrs['style']['color'] ) {
				unset( $attrs['style']['color'] );
			}
			if ( array() === $attrs['style'] ) {
				unset( $attrs['style'] );
			}
		}
	}

	return $attrs;
}

/**
 * Migration à la volée au rendu : le contenu enregistré avec les anciens attributs
 * s'affiche (et suit la palette) avant même sa réécriture en base.
 * Passe avant la création de WP_Block, donc les supports natifs (fond, texte)
 * voient aussi les attributs migrés.
 *
 * @param array $parsed_block Bloc analysé.
 * @return array
 */
function elb_astro_migrate_section_block_data( $parsed_block ) {
	if (
		isset( $parsed_block['blockName'] ) && 'elb/section' === $parsed_block['blockName']
		&& isset( $parsed_block['attrs'] ) && is_array( $parsed_block['attrs'] )
		&& elb_astro_section_has_legacy_attrs( $parsed_block['attrs'] )
	) {
		$parsed_block['attrs'] = elb_astro_migrate_section_attrs( $parsed_block['attrs'] );
	}
	return $parsed_block;
}
add_filter( 'render_block_data', 'elb_astro_migrate_section_block_data' );

/**
 * Palette (slug + couleur) passée au script éditeur pour la migration JS (deprecated).
 */
function elb_astro_section_editor_palette_script() {
	wp_add_inline_script(
		'elb-astro-section-editor',
		'window.elbAstroThemePalette = ' . wp_json_encode( elb_astro_theme_palette() ) . ';',
		'before'
	);
}
