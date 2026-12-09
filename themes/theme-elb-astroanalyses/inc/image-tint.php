<?php
/**
 * Teinte dorée réglable image par image, depuis l'éditeur de page.
 *
 * @package ELB_Astroanalys
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'enqueue_block_editor_assets',
	function () {
		wp_enqueue_script(
			'elb-image-tint',
			ELB_ASTRO_URI . '/assets/js/image-tint.js',
			array( 'wp-hooks', 'wp-compose', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
			ELB_ASTRO_VERSION,
			true
		);
	}
);
