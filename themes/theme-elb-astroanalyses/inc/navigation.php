<?php
/**
 * Navigation : injecte la référence du wp_navigation « menu-principal » (par slug,
 * donc indépendante de l'ID) dans la partie de modèle `header` fournie par le thème.
 *
 * Sans `ref`, le bloc core/navigation résout un menu différemment côté serveur
 * (dernier wp_navigation publié) et côté éditeur : l'aperçu du Site Editor montrait
 * un autre menu. Le filtre ne touche que le gabarit issu du fichier (source "theme") ;
 * une personnalisation enregistrée en base (source "custom") reste intacte.
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ajoute `"ref":<ID>` au bloc navigation du contenu, sauf s'il en a déjà un.
 *
 * @param string $content Contenu de la partie de modèle.
 * @return string
 */
function elb_astro_inject_navigation_ref( $content ) {
	if ( ! is_string( $content ) || false === strpos( $content, '<!-- wp:navigation {' ) ) {
		return $content;
	}
	// Uniquement un menu PUBLIÉ (get_page_by_path renverrait aussi un brouillon / une corbeille).
	$found = get_posts(
		array(
			'post_type'              => 'wp_navigation',
			'name'                   => 'menu-principal',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'orderby'                => 'ID',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);
	if ( empty( $found ) ) {
		return $content;
	}
	$nav = $found[0];
	return preg_replace_callback(
		'/<!-- wp:navigation \{([^\n]*?)(\/?-->)/',
		static function ( $m ) use ( $nav ) {
			if ( false !== strpos( $m[1], '"ref"' ) ) {
				return $m[0];
			}
			// Attributs vides (`{}`) : pas de virgule, sinon JSON invalide.
			$sep = ( 0 === strpos( ltrim( $m[1] ), '}' ) ) ? '' : ',';
			return '<!-- wp:navigation {"ref":' . (int) $nav->ID . $sep . $m[1] . $m[2];
		},
		$content,
		1
	);
}

/**
 * @param WP_Block_Template|null $template Gabarit.
 * @return WP_Block_Template|null
 */
function elb_astro_filter_header_template( $template ) {
	if (
		$template instanceof WP_Block_Template
		&& 'wp_template_part' === $template->type
		&& 'header' === $template->slug
		&& 'theme' === $template->source
		&& get_stylesheet() === $template->theme
	) {
		$template->content = elb_astro_inject_navigation_ref( $template->content );
	}
	return $template;
}
add_filter( 'get_block_file_template', 'elb_astro_filter_header_template' );
add_filter( 'get_block_template', 'elb_astro_filter_header_template' );

/**
 * @param WP_Block_Template[] $templates Liste de gabarits.
 * @return WP_Block_Template[]
 */
function elb_astro_filter_header_templates( $templates ) {
	return is_array( $templates ) ? array_map( 'elb_astro_filter_header_template', $templates ) : $templates;
}
add_filter( 'get_block_templates', 'elb_astro_filter_header_templates' );
