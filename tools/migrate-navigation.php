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
$out   = '';
foreach ( $items as $item ) {
	if ( (int) $item->menu_item_parent ) {
		continue; // menu plat uniquement.
	}
	$attrs = array(
		'label' => $item->title,
		'url'   => $item->url,
		'kind'  => 'custom',
	);
	$out .= '<!-- wp:navigation-link ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ' /-->' . "\n";
}
$existing = get_page_by_path( 'menu-principal', OBJECT, 'wp_navigation' );
$args     = array(
	'post_type'    => 'wp_navigation',
	'post_status'  => 'publish',
	'post_title'   => 'Menu principal',
	'post_name'    => 'menu-principal',
	'post_content' => $out,
);
if ( $existing ) {
	$args['ID']        = $existing->ID;
	$args['post_date'] = current_time( 'mysql' ); // reste le plus récent.
	$id                = wp_update_post( $args, true );
} else {
	$id = wp_insert_post( $args, true );
}
if ( is_wp_error( $id ) ) {
	WP_CLI::error( $id->get_error_message() );
}
WP_CLI::success( "wp_navigation #$id : " . count( $items ) . ' éléments.' );
