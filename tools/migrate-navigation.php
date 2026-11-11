<?php
/**
 * Crée / met à jour le wp_navigation "Menu principal" à partir du menu classique
 * assigné à l'emplacement 'primary'. Idempotent. Usage : wp eval-file tools/migrate-navigation.php
 * Le bloc core/navigation du header (sans ref) utilise le wp_navigation publié le plus récent.
 */
$locations = get_nav_menu_locations();
$menu_id   = $locations['primary'] ?? 0;
if ( ! $menu_id ) {
	WP_CLI::error( "Aucun menu à l'emplacement 'primary'." );
}
$items = wp_get_nav_menu_items( $menu_id );
if ( false === $items || is_wp_error( $items ) ) {
	WP_CLI::error( "Menu #$menu_id introuvable ou illisible (wp_get_nav_menu_items a échoué)." );
}
$blocks = array();
foreach ( $items as $item ) {
	if ( (int) $item->menu_item_parent ) {
		continue; // menu plat uniquement.
	}
	$url = (string) $item->url;
	// Même règle que elb_astro_onepage_menu_url() : ancres nues -> page d'accueil.
	if ( '' === $url || '#' === $url[0] || ( strlen( $url ) > 1 && '/' === $url[0] && '#' === $url[1] ) ) {
		$url = home_url( '/' ) . ltrim( $url, '/' );
	}
	// serialize_blocks() échappe correctement les `--` et guillemets des libellés.
	$blocks[] = array(
		'blockName'    => 'core/navigation-link',
		'attrs'        => array(
			'label' => $item->title,
			'url'   => $url,
			'kind'  => 'custom',
		),
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	);
}
$out = implode( "\n", array_map( 'serialize_block', $blocks ) ) . "\n";
$existing = get_page_by_path( 'menu-principal', OBJECT, 'wp_navigation' );
$args     = array(
	'post_type'    => 'wp_navigation',
	'post_status'  => 'publish',
	'post_title'   => wp_slash( 'Menu principal' ),
	'post_name'    => 'menu-principal',
	'post_content' => wp_slash( $out ),
);
if ( $existing ) {
	$args['ID']        = $existing->ID;
	$args['post_date']     = current_time( 'mysql' ); // reste le plus récent.
	$args['post_date_gmt'] = current_time( 'mysql', true );
	$id                = wp_update_post( $args, true );
} else {
	$id = wp_insert_post( $args, true );
}
if ( is_wp_error( $id ) ) {
	WP_CLI::error( $id->get_error_message() );
}
WP_CLI::success( "wp_navigation #$id : " . count( $blocks ) . ' éléments.' );
