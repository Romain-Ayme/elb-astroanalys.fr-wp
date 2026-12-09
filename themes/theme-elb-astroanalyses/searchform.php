<?php
/**
 * Formulaire de recherche.
 *
 * @package ELB_Astroanalyses
 */
$uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="elb-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>"><?php esc_html_e( 'Rechercher', 'elb-astro' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $uid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Rechercher un article…', 'elb-astro' ); ?>">
	<input type="hidden" name="post_type" value="post">
	<button type="submit"><?php esc_html_e( 'OK', 'elb-astro' ); ?></button>
</form>
