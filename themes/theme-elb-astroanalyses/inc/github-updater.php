<?php
/**
 * Mises à jour automatiques du thème depuis les releases GitHub.
 *
 * Le dépôt publie, à chaque release, une archive « theme-elb-astroanalyses.zip ».
 * WordPress (6.1+) interroge ce fichier via l'en-tête « Update URI » de style.css.
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ELB_ASTRO_GH_REPO  = 'Romain-Ayme/elb-astroanalyses.fr-wp';
const ELB_ASTRO_GH_ASSET = 'theme-elb-astroanalyses.zip';

/**
 * Dernière release GitHub (mise en cache 6 h).
 *
 * @return array{version:string,url:string,package:string}|null
 */
function elb_astro_gh_latest_release() {
	$cached = get_site_transient( 'elb_astro_gh_release' );
	if ( false !== $cached ) {
		return $cached ? $cached : null;
	}

	$out = null;
	$res = wp_remote_get(
		'https://api.github.com/repos/' . ELB_ASTRO_GH_REPO . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ),
			),
		)
	);
	if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( ! empty( $data['tag_name'] ) ) {
			foreach ( (array) ( $data['assets'] ?? array() ) as $asset ) {
				if ( ( $asset['name'] ?? '' ) === ELB_ASTRO_GH_ASSET && ! empty( $asset['browser_download_url'] ) ) {
					$out = array(
						'version' => ltrim( $data['tag_name'], 'vV' ),
						'url'     => $data['html_url'] ?? 'https://github.com/' . ELB_ASTRO_GH_REPO,
						'package' => $asset['browser_download_url'],
					);
					break;
				}
			}
		}
	}

	set_site_transient( 'elb_astro_gh_release', $out ? $out : 0, 6 * HOUR_IN_SECONDS );
	return $out;
}

/**
 * Filtre « update_themes_{hostname} » : hostname de l'en-tête Update URI (github.com).
 *
 * @param array|false $update           Mise à jour déjà trouvée.
 * @param array       $theme_data       En-têtes du thème.
 * @param string      $theme_stylesheet Dossier du thème.
 * @return array|false
 */
function elb_astro_gh_theme_update( $update, $theme_data, $theme_stylesheet ) {
	if ( 'theme-elb-astroanalyses' !== $theme_stylesheet ) {
		return $update;
	}
	$release = elb_astro_gh_latest_release();
	if ( ! $release ) {
		return $update;
	}
	return array(
		'id'      => $theme_data['UpdateURI'],
		'theme'   => $theme_stylesheet,
		'version' => $release['version'],
		'url'     => $release['url'],
		'package' => $release['package'],
	);
}
add_filter( 'update_themes_github.com', 'elb_astro_gh_theme_update', 10, 3 );
