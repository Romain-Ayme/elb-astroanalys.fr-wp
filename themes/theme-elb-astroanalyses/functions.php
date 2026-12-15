<?php
/**
 * ELB Astroanalyses theme functions and definitions.
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ELB_ASTRO_VERSION', '2.0.0' );
define( 'ELB_ASTRO_DIR', get_template_directory() );
define( 'ELB_ASTRO_URI', get_template_directory_uri() );

require_once ELB_ASTRO_DIR . '/inc/section-migration.php';
require_once ELB_ASTRO_DIR . '/inc/cf7-default-form.php';
require_once ELB_ASTRO_DIR . '/inc/navigation.php';
require_once ELB_ASTRO_DIR . '/inc/github-updater.php';

/**
 * Contact Form 7 : sans autop, les retours à la ligne du modèle ne deviennent pas des &lt;br&gt;.
 * (Sinon &lt;br&gt; entre label, champs, note d’aide, etc.)
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Enqueue scripts and styles.
 */
function elb_astro_scripts_styles() {
	wp_enqueue_style(
		'elb-astro-main',
		ELB_ASTRO_URI . '/assets/css/main.css',
		array(),
		ELB_ASTRO_VERSION
	);
	wp_enqueue_script(
		'elb-astro-theme',
		ELB_ASTRO_URI . '/assets/js/theme.js',
		array(),
		ELB_ASTRO_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'elb_astro_scripts_styles' );

/**
 * Register navigation menus.
 */
function elb_astro_register_menus() {
	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'elb-astro' ),
			'footer'  => __( 'Menu du pied de page', 'elb-astro' ),
		)
	);
}
add_action( 'after_setup_theme', 'elb_astro_register_menus' );

/**
 * Theme setup.
 */
function elb_astro_setup() {
	load_theme_textdomain( 'elb-astro', ELB_ASTRO_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 80,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// Alignements « large » et « pleine largeur » (Groupe, etc.).
	add_theme_support( 'align-wide' );

	// Make Gutenberg previews match the front-end styles.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );
}
add_action( 'after_setup_theme', 'elb_astro_setup' );

/**
 * Register theme blocks.
 *
 * Tous les blocs sont enregistrés depuis leur block.json. Pour « Section » et
 * « Titre stylé », le script éditeur est enregistré ici d'abord (avec ses dépendances
 * wp-block-editor, etc.) et block.json le référence par son handle — sans ces
 * dépendances explicites le bloc casse dans Gutenberg.
 */
function elb_astro_register_blocks() {
	foreach ( array( 'blog-list', 'blog-sidebar', 'single-article' ) as $block ) {
		register_block_type( ELB_ASTRO_DIR . '/blocks/' . $block );
	}

	$deps = array(
		'wp-blocks',
		'wp-element',
		'wp-block-editor',
		'wp-components',
		'wp-data',
		'wp-i18n',
	);

	$editor_blocks = array(
		'section-title' => 'elb-astro-section-title-editor',
		'section'       => 'elb-astro-section-editor',
	);
	foreach ( $editor_blocks as $block => $handle ) {
		$script_path = ELB_ASTRO_DIR . '/assets/js/blocks/' . $block . '.js';
		if ( ! file_exists( $script_path ) ) {
			continue;
		}
		wp_register_script(
			$handle,
			ELB_ASTRO_URI . '/assets/js/blocks/' . $block . '.js',
			$deps,
			ELB_ASTRO_VERSION . '.' . (string) filemtime( $script_path ),
			true
		);
		register_block_type( ELB_ASTRO_DIR . '/blocks/' . $block );
	}

	// Palette du theme.json pour la migration côté éditeur (deprecated de elb/section).
	elb_astro_section_editor_palette_script();
}
add_action( 'init', 'elb_astro_register_blocks' );

/**
 * Style de bloc « Alinéa » pour les paragraphes (règle dans src/input.css).
 */
function elb_astro_register_block_styles() {
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'alinea',
			'label' => __( 'Alinéa', 'elb-astro' ),
		)
	);
}
add_action( 'init', 'elb_astro_register_block_styles' );

/**
 * Shortcode [elb_year] : année courante (utilisé dans les parties de modèle).
 *
 * @return string
 */
function elb_astro_year_shortcode() {
	return esc_html( wp_date( 'Y' ) );
}
add_shortcode( 'elb_year', 'elb_astro_year_shortcode' );

/**
 * Shortcode [elb_site_name] : titre du site.
 *
 * @return string
 */
function elb_astro_site_name_shortcode() {
	return esc_html( get_bloginfo( 'name' ) );
}
add_shortcode( 'elb_site_name', 'elb_astro_site_name_shortcode' );
