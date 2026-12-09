<?php
/**
 * Édition du contenu : palette du site et modèles de sections.
 *
 * Objectif : composer une page dans l'éditeur WordPress en cliquant, avec un aperçu
 * identique au site (couleurs, titres, fonds étoilés).
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Modèles : « + » > Modèles > Sections ELB. Titre et texte à remplacer, couleurs déjà réglées.
 */
add_action(
	'init',
	function () {
		if ( ! function_exists( 'register_block_pattern' ) ) {
			return;
		}
		register_block_pattern_category( 'elb-sections', array( 'label' => __( 'Sections ELB', 'elb-astro' ) ) );

		$violet = '<!-- wp:elb/section {"title":"Titre de la section","titleBgColor":"var(--color-violet)","titleTextColor":"var(--color-bg)","contentTextColor":"var(--elb-gold-light)","style":{"color":{"background":"var(--color-violet)"}}} --><!-- wp:paragraph --><p>Votre texte ici.</p><!-- /wp:paragraph --><!-- /wp:elb/section -->';
		$or     = '<!-- wp:elb/section {"title":"Titre de la section","titleBgColor":"var(--color-violet)","titleTextColor":"var(--color-bg)","contentTextColor":"var(--color-violet)"} --><!-- wp:paragraph --><p>Votre texte ici.</p><!-- /wp:paragraph --><!-- /wp:elb/section -->';

		register_block_pattern(
			'elb/section-violette',
			array(
				'title'       => __( 'Section violette (fond étoilé)', 'elb-astro' ),
				'categories'  => array( 'elb-sections' ),
				'description' => __( 'Titre doré, fond violet étoilé, texte clair.', 'elb-astro' ),
				'content'     => $violet,
			)
		);
		register_block_pattern(
			'elb/section-or',
			array(
				'title'       => __( 'Section vieil or', 'elb-astro' ),
				'categories'  => array( 'elb-sections' ),
				'description' => __( 'Bandeau violet pour le titre, fond vieil or, texte violet.', 'elb-astro' ),
				'content'     => $or,
			)
		);
	}
);

/**
 * Éditeur : feuille de style dédiée + page d'accueil sans titre de page, avec le même décalage que le site.
 */
add_action(
	'after_setup_theme',
	function () {
		add_editor_style( 'assets/css/editor.css' );
	},
	20
);

add_action(
	'enqueue_block_assets',
	function () {
		$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
		if ( is_admin() && $post_id && (int) get_option( 'page_on_front' ) === $post_id ) {
			wp_register_style( 'elb-editor-front', false, array(), ELB_ASTRO_VERSION );
			wp_enqueue_style( 'elb-editor-front' );
			wp_add_inline_style( 'elb-editor-front', '.edit-post-visual-editor__post-title-wrapper{display:none}.editor-styles-wrapper .is-root-container.is-root-container{padding-top:4rem !important}' );
		}
	}
);
