<?php
/**
 * Couleurs du site, modifiables dans Apparence > Personnaliser > Couleurs du site.
 *
 * Tout le thème (site, éditeur, blocs) utilise ces variables CSS : changer une couleur ici
 * la change partout, y compris dans les sections déjà créées.
 *
 * @package ELB_Astroanalyses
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
	$vars .= '--color-text-light:var(--color-bg);--color-placeholder:var(--elb-gold-soft);--color-footer-bg:var(--color-violet);--elb-ink:color-mix(in srgb,var(--color-violet) 70%,black);';
	return ':root{' . $vars . '}';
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
