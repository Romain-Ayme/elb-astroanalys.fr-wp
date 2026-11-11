<?php
/**
 * Réécrit en base les anciens attributs hex des blocs elb/section (et de leurs
 * descendants) vers les slugs de la palette. Idempotent.
 *
 * Usage : wp eval-file tools/migrate-front-page.php [--dry-run non supporté : sauvegarder la base avant]
 *
 * Traite la page d'accueil (page_on_front, sinon slug « accueil ») puis tout autre
 * contenu contenant wp:elb/section ou wp:elb/section-title.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! function_exists( 'elb_astro_migrate_section_attrs' ) ) {
	WP_CLI::error( 'Le thème elb-astroanalyses doit être actif (elb_astro_migrate_section_attrs introuvable).' );
}

/**
 * Migre récursivement les blocs elb/section.
 *
 * @param array $blocks Blocs analysés.
 * @param int   $count  Compteur de blocs modifiés (par référence).
 * @return array
 */
function elb_astro_migrate_blocks_recursive( array $blocks, &$count ) {
	foreach ( $blocks as $i => $block ) {
		if (
			isset( $block['blockName'] ) && 'elb/section' === $block['blockName']
			&& isset( $block['attrs'] ) && is_array( $block['attrs'] )
		) {
			$new = elb_astro_migrate_section_attrs( $block['attrs'] );
			if ( $new !== $block['attrs'] ) {
				$blocks[ $i ]['attrs'] = $new;
				$count++;
			}
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$blocks[ $i ]['innerBlocks'] = elb_astro_migrate_blocks_recursive( $block['innerBlocks'], $count );
		}
	}
	return $blocks;
}

// Page d'accueil.
$front_id = (int) get_option( 'page_on_front' );
if ( ! $front_id || ! get_post( $front_id ) ) {
	$front = get_page_by_path( 'accueil' );
	$front_id = $front ? (int) $front->ID : 0;
}
if ( ! $front_id ) {
	WP_CLI::error( 'Page d\'accueil introuvable (page_on_front vide et aucune page « accueil »).' );
}

$ids = get_posts(
	array(
		'post_type'      => 'any',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);
$ids = array_unique( array_merge( array( $front_id ), array_map( 'intval', $ids ) ) );

$total = 0;
foreach ( $ids as $id ) {
	$post = get_post( $id );
	if ( ! $post || in_array( $post->post_type, array( 'revision', 'auto-draft' ), true ) ) {
		continue;
	}
	$content = $post->post_content;
	if ( false === strpos( $content, 'wp:elb/section' ) ) { // couvre aussi wp:elb/section-title.
		continue;
	}

	$count  = 0;
	$blocks = parse_blocks( $content );
	$blocks = elb_astro_migrate_blocks_recursive( $blocks, $count );
	if ( 0 === $count ) {
		WP_CLI::log( sprintf( 'Post %d (%s) : 0 bloc migré', $id, $post->post_type ) );
		continue;
	}

	$new_content = serialize_blocks( $blocks );
	$result      = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $new_content ) ), true );
	if ( is_wp_error( $result ) ) {
		WP_CLI::warning( sprintf( 'Post %d : échec (%s)', $id, $result->get_error_message() ) );
		continue;
	}
	$total += $count;
	WP_CLI::log( sprintf( 'Post %d (%s) : %d bloc(s) migré(s)', $id, $post->post_type, $count ) );
}

WP_CLI::success( sprintf( '%d blocs migrés', $total ) );
