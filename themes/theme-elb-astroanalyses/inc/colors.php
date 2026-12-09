<?php
/**
 * Couleurs du site, modifiables dans Apparence > Personnaliser > Couleurs du site.
 *
 * Tout le thème (site, éditeur, blocs) utilise ces variables CSS : changer une couleur ici
 * la change partout, y compris dans les sections déjà créées.
 *
 * @package ELB_Astroanalys
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Couleurs : slug => [ réglage, variable CSS, libellé, défaut, description ].
 */
function elb_astro_color_settings() {
	return array(
		'violet'     => array( '--color-violet', __( 'Violet (fonds sombres, en-tête, pied de page)', 'elb-astro' ), '#3a2750' ),
		'bg'         => array( '--color-bg', __( 'Vieil or (fond du site, boutons)', 'elb-astro' ), '#b0903f' ),
		'gold-soft'  => array( '--elb-gold-soft', __( 'Or doux (menu, texte sur le violet)', 'elb-astro' ), '#c2a55a' ),
		'gold-light' => array( '--elb-gold-light', __( 'Or clair (titres et liens sur le violet)', 'elb-astro' ), '#e8d08a' ),
		'text'       => array( '--color-text-dark', __( 'Texte', 'elb-astro' ), '#320166' ),
		'quote'      => array( '--elb-quote-base', __( 'Texte de citation (voile violet)', 'elb-astro' ), '#583777' ),
		'stars'      => array( '--elb-stars-color', __( 'Étoiles du fond violet', 'elb-astro' ), '#f1e0a4' ),
		'stars_gold' => array( '--elb-stars-gold-color', __( 'Étoiles du fond or', 'elb-astro' ), '#3a2750' ),
	);
}

/**
 * Valeur d'une couleur (réglage du Personnaliser ou défaut).
 */
function elb_astro_color( $slug ) {
	$all = elb_astro_color_settings();
	$def = isset( $all[ $slug ] ) ? $all[ $slug ][2] : '#000000';
	$val = sanitize_hex_color( get_theme_mod( 'elb_color_' . $slug, $def ) );
	return $val ? $val : $def;
}

/**
 * CSS des variables (même contenu sur le site et dans l'éditeur).
 */
function elb_astro_colors_css() {
	$vars = '';
	foreach ( elb_astro_color_settings() as $slug => $def ) {
		$vars .= $def[0] . ':' . elb_astro_color( $slug ) . ';';
	}
	$vars .= '--elb-img-tint:' . ( elb_astro_sanitize_tint( get_theme_mod( 'elb_img_tint', 80 ) ) / 100 ) . ';';
	$vars .= '--elb-stars:url("' . elb_astro_stars_uri( elb_astro_color( 'stars' ) ) . '");--elb-stars-gold:url("' . elb_astro_stars_uri( elb_astro_color( 'stars_gold' ), '1' ) . '");--elb-quote:color-mix(in srgb,var(--elb-quote-base) 90%,transparent);';
	$vars .= '--color-text-light:var(--color-bg);--color-placeholder:var(--elb-gold-soft);--color-footer-bg:var(--color-violet);--elb-ink:color-mix(in srgb,var(--color-violet) 70%,black);';
	return ':root{' . $vars . '}';
}

/**
 * Teinte des images : entier de 0 à 100.
 */
function elb_astro_sanitize_tint( $value ) {
	return max( 0, min( 100, (int) $value ) );
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'elb_colors',
			array(
				'title'       => __( 'Couleurs du site', 'elb-astro' ),
				'priority'    => 30,
				'description' => __( 'Modifiez les couleurs de tout le site : elles s’appliquent aussi aux sections de la page d’accueil et dans l’éditeur.', 'elb-astro' ),
			)
		);
		foreach ( elb_astro_color_settings() as $slug => $def ) {
			$wp_customize->add_setting(
				'elb_color_' . $slug,
				array(
					'default'           => $def[2],
					'sanitize_callback' => 'sanitize_hex_color',
					'transport'         => 'refresh',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'elb_color_' . $slug,
					array(
						'label'   => $def[1],
						'section' => 'elb_colors',
					)
				)
			);
		}

		$wp_customize->add_setting(
			'elb_img_tint',
			array(
				'default'           => 80,
				'sanitize_callback' => 'elb_astro_sanitize_tint',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'elb_img_tint',
			array(
				'type'        => 'range',
				'section'     => 'elb_colors',
				'label'       => __( 'Teinte dorée des images (%)', 'elb-astro' ),
				'description' => __( '0 = images en couleurs d’origine, 100 = teinte dorée maximale.', 'elb-astro' ),
				'input_attrs' => array(
					'min'  => 0,
					'max'  => 100,
					'step' => 5,
				),
			)
		);
	}
);

// Site : après la feuille de style du thème.
add_action(
	'wp_head',
	function () {
		echo '<style id="elb-colors">' . elb_astro_colors_css() . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	},
	100
);

// Éditeur de blocs.
add_action(
	'enqueue_block_assets',
	function () {
		if ( ! is_admin() ) {
			return;
		}
		wp_register_style( 'elb-editor-colors', false, array(), ELB_ASTRO_VERSION );
		wp_enqueue_style( 'elb-editor-colors' );
		wp_add_inline_style( 'elb-editor-colors', elb_astro_colors_css() );
	}
);

// Palette des sélecteurs de couleur : renvoie aux variables (le contenu suit les réglages).
add_action(
	'after_setup_theme',
	function () {
		$names = array(
			'violet'     => __( 'Violet', 'elb-astro' ),
			'bg'         => __( 'Vieil or', 'elb-astro' ),
			'gold-soft'  => __( 'Or doux', 'elb-astro' ),
			'gold-light' => __( 'Or clair', 'elb-astro' ),
			'text'       => __( 'Texte', 'elb-astro' ),
		);
		$palette = array();
		foreach ( elb_astro_color_settings() as $slug => $def ) {
			if ( ! isset( $names[ $slug ] ) ) {
				continue;
			}
			$palette[] = array(
				'name'  => $names[ $slug ],
				'slug'  => 'elb-' . $slug,
				'color' => 'var(' . $def[0] . ')',
			);
		}
		add_theme_support( 'editor-color-palette', $palette );
	},
	30
);

/**
 * Étoiles en SVG : la couleur est insérée dans l'image (un SVG ne peut pas lire une variable CSS).
 *
 * @param string $hex Couleur hexadécimale.
 * @return string URI data: de l'image.
 */
function elb_astro_stars_uri( $hex, $opacity = '1' ) {
	$svg = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='360' height='360' opacity='OPAC'%3E%3Cg fill='STARCOLOR'%3E%3Ccircle cx='22' cy='40' r='1.2' opacity='.8'/%3E%3Ccircle cx='96' cy='18' r='.7' opacity='.55'/%3E%3Ccircle cx='150' cy='72' r='1.6' opacity='.9'/%3E%3Ccircle cx='214' cy='30' r='.8' opacity='.6'/%3E%3Ccircle cx='286' cy='64' r='1.1' opacity='.75'/%3E%3Ccircle cx='334' cy='22' r='.7' opacity='.5'/%3E%3Ccircle cx='54' cy='128' r='.8' opacity='.55'/%3E%3Ccircle cx='120' cy='160' r='1.3' opacity='.8'/%3E%3Ccircle cx='188' cy='122' r='.7' opacity='.5'/%3E%3Ccircle cx='252' cy='150' r='1.7' opacity='.95'/%3E%3Ccircle cx='318' cy='118' r='.9' opacity='.6'/%3E%3Ccircle cx='14' cy='214' r='1' opacity='.7'/%3E%3Ccircle cx='82' cy='246' r='1.5' opacity='.85'/%3E%3Ccircle cx='140' cy='220' r='.7' opacity='.5'/%3E%3Ccircle cx='206' cy='262' r='1' opacity='.7'/%3E%3Ccircle cx='270' cy='226' r='.8' opacity='.55'/%3E%3Ccircle cx='340' cy='258' r='1.4' opacity='.85'/%3E%3Ccircle cx='46' cy='310' r='.7' opacity='.5'/%3E%3Ccircle cx='112' cy='336' r='1.1' opacity='.75'/%3E%3Ccircle cx='176' cy='302' r='.8' opacity='.55'/%3E%3Ccircle cx='238' cy='338' r='1.3' opacity='.8'/%3E%3Ccircle cx='306' cy='312' r='.7' opacity='.5'/%3E%3C/g%3E%3Cg stroke='STARCOLOR' stroke-width='.6' opacity='.7'%3E%3Cpath d='M150 64v16M142 72h16'/%3E%3Cpath d='M252 142v16M244 150h16'/%3E%3C/g%3E%3C/svg%3E";
	return str_replace( array( 'STARCOLOR', 'OPAC' ), array( '%23' . ltrim( $hex, '#' ), $opacity ), $svg );
}
