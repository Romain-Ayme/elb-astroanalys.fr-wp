<?php
/**
 * Plugin Name:       CF7 Time Field
 * Description:       Ajoute les balises Contact Form 7 [time] et [time*] (champ HTML5 &lt;input type="time"&gt;).
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Romain AYME
 * Author URI:        https://romain-ay.me
 * License:           GPL-2.0-or-later
 * Text Domain:       cf7-time-field
 *
 * @package CF7_Time_Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enregistre les balises time / time* une fois CF7 chargé.
 */
function cf7_time_field_register_tags() {
	if ( ! function_exists( 'wpcf7_add_form_tag' ) ) {
		return;
	}

	wpcf7_add_form_tag(
		array( 'time', 'time*' ),
		'cf7_time_field_form_tag_handler',
		array(
			'name-attr' => true,
		)
	);
}
add_action( 'wpcf7_init', 'cf7_time_field_register_tags', 10, 0 );

/**
 * Avertit en admin si Contact Form 7 n’est pas disponible (sans bloquer l’activation).
 */
function cf7_time_field_admin_notice_missing_cf7() {
	if ( ! current_user_can( 'activate_plugins' ) || function_exists( 'wpcf7_add_form_tag' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'CF7 Time Field nécessite Contact Form 7 : installez-le et activez-le pour que les balises [time] fonctionnent.', 'cf7-time-field' )
	);
}
add_action( 'admin_notices', 'cf7_time_field_admin_notice_missing_cf7' );

/**
 * Vérifie le format d’heure (aligné sur wpcf7_is_time quand disponible).
 *
 * @param string $value Valeur soumise.
 * @return bool
 */
function cf7_time_field_is_valid_time( $value ) {
	if ( function_exists( 'wpcf7_is_time' ) ) {
		return wpcf7_is_time( $value );
	}
	return (bool) preg_match( '/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $value );
}

/**
 * Secondes depuis minuit pour une heure HH:MM ou HH:MM:SS.
 *
 * @param string $t Heure.
 * @return int
 */
function cf7_time_field_to_seconds( $t ) {
	$parts = explode( ':', $t );
	$h     = isset( $parts[0] ) ? (int) $parts[0] : 0;
	$m     = isset( $parts[1] ) ? (int) $parts[1] : 0;
	$s     = isset( $parts[2] ) ? (int) $parts[2] : 0;
	return min( 86399, max( 0, $h * 3600 + $m * 60 + $s ) );
}

/**
 * Lit min: ou max: depuis les options de balise CF7.
 *
 * @param WPCF7_FormTag $tag Balise.
 * @param string        $key min ou max.
 * @return string Chaîne HH:MM ou HH:MM:SS, ou vide.
 */
function cf7_time_field_parse_bound( $tag, $key ) {
	if ( ! is_object( $tag ) || ! isset( $tag->options ) || ! is_array( $tag->options ) ) {
		return '';
	}
	$prefix = $key . ':';
	foreach ( $tag->options as $opt ) {
		if ( ! is_string( $opt ) ) {
			continue;
		}
		if ( 0 !== stripos( $opt, $prefix ) ) {
			continue;
		}
		$val = trim( substr( $opt, strlen( $prefix ) ) );
		if ( cf7_time_field_is_valid_time( $val ) ) {
			return $val;
		}
	}
	return '';
}

/**
 * Rendu HTML du champ time.
 *
 * @param WPCF7_FormTag $tag Balise.
 * @return string
 */
function cf7_time_field_form_tag_handler( $tag ) {
	if ( ! is_object( $tag ) || empty( $tag->name ) ) {
		return '';
	}

	$validation_error = wpcf7_get_validation_error( $tag->name );
	$class            = wpcf7_form_controls_class( $tag->type );
	$class           .= ' wpcf7-validates-as-time';

	if ( $validation_error ) {
		$class .= ' wpcf7-not-valid';
	}

	$atts = array(
		'type'  => 'time',
		'name'  => $tag->name,
		'class' => $tag->get_class_option( $class ),
		'id'    => $tag->get_id_option(),
	);

	$tabindex = $tag->get_option( 'tabindex', 'signed_int', true );
	if ( '' !== $tabindex && null !== $tabindex ) {
		$atts['tabindex'] = (int) $tabindex;
	}

	$min = cf7_time_field_parse_bound( $tag, 'min' );
	$max = cf7_time_field_parse_bound( $tag, 'max' );
	if ( $min ) {
		$atts['min'] = $min;
	}
	if ( $max ) {
		$atts['max'] = $max;
	}

	$step = $tag->get_option( 'step', 'int', true );
	if ( '' !== $step && null !== $step && is_numeric( $step ) ) {
		$atts['step'] = (int) $step;
	}

	if ( $tag->has_option( 'readonly' ) ) {
		$atts['readonly'] = 'readonly';
	}

	if ( method_exists( $tag, 'get_autocomplete_option' ) ) {
		$auto = $tag->get_autocomplete_option();
		if ( false !== $auto ) {
			$atts['autocomplete'] = $auto;
		}
	}

	if ( $tag->is_required() ) {
		$atts['aria-required'] = 'true';
	}

	if ( $validation_error ) {
		$atts['aria-invalid']     = 'true';
		$atts['aria-describedby'] = wpcf7_get_validation_error_reference( $tag->name );
	} else {
		$atts['aria-invalid'] = 'false';
	}

	$value = (string) reset( $tag->values );
	if ( $tag->has_option( 'placeholder' ) || $tag->has_option( 'watermark' ) ) {
		$atts['placeholder'] = $value;
		$value               = '';
	}
	$value = $tag->get_default_option( $value );
	if ( $value && cf7_time_field_is_valid_time( $value ) ) {
		$atts['value'] = $value;
	}

	$hangover = wpcf7_get_hangover( $tag->name, isset( $atts['value'] ) ? $atts['value'] : '' );
	if ( $hangover && cf7_time_field_is_valid_time( $hangover ) ) {
		$atts['value'] = $hangover;
	} elseif ( ! isset( $atts['value'] ) ) {
		$atts['value'] = '';
	}

	$html = sprintf(
		'<span class="wpcf7-form-control-wrap" data-name="%1$s"><input %2$s />%3$s</span>',
		esc_attr( $tag->name ),
		wpcf7_format_atts( $atts ),
		$validation_error
	);

	return $html;
}

/**
 * Messages d’erreur personnalisables (onglet Messages du formulaire).
 *
 * @param array $messages Messages CF7.
 * @return array
 */
function cf7_time_field_messages( $messages ) {
	return array_merge(
		$messages,
		array(
			'invalid_time'   => array(
				'description' => __( 'Format d’heure invalide', 'cf7-time-field' ),
				'default'     => __( 'Veuillez saisir une heure valide (format HH:MM).', 'cf7-time-field' ),
			),
			'time_too_early' => array(
				'description' => __( 'Heure inférieure au minimum', 'cf7-time-field' ),
				'default'     => __( 'Cette heure est trop tôt.', 'cf7-time-field' ),
			),
			'time_too_late'  => array(
				'description' => __( 'Heure supérieure au maximum', 'cf7-time-field' ),
				'default'     => __( 'Cette heure est trop tard.', 'cf7-time-field' ),
			),
		)
	);
}
add_filter( 'wpcf7_messages', 'cf7_time_field_messages', 10, 1 );

/**
 * Validation : requis, format, min/max, step.
 *
 * @param WPCF7_Validation $result Résultat.
 * @param WPCF7_FormTag    $tag    Balise.
 * @return WPCF7_Validation
 */
function cf7_time_field_validate( $result, $tag ) {
	$name = $tag->name;
	if ( '' === $name ) {
		return $result;
	}

	$value = isset( $_POST[ $name ] ) ? trim( wp_unslash( (string) $_POST[ $name ] ) ) : '';

	if ( $tag->is_required() && '' === $value ) {
		$result->invalidate( $tag, wpcf7_get_message( 'invalid_required' ) );
		return $result;
	}

	if ( '' === $value ) {
		return $result;
	}

	if ( ! cf7_time_field_is_valid_time( $value ) ) {
		$result->invalidate( $tag, wpcf7_get_message( 'invalid_time' ) );
		return $result;
	}

	$vs = cf7_time_field_to_seconds( $value );

	$min = cf7_time_field_parse_bound( $tag, 'min' );
	$max = cf7_time_field_parse_bound( $tag, 'max' );

	if ( $min && $vs < cf7_time_field_to_seconds( $min ) ) {
		$result->invalidate( $tag, wpcf7_get_message( 'time_too_early' ) );
		return $result;
	}
	if ( $max && $vs > cf7_time_field_to_seconds( $max ) ) {
		$result->invalidate( $tag, wpcf7_get_message( 'time_too_late' ) );
		return $result;
	}

	$step = $tag->get_option( 'step', 'int', true );
	if ( is_numeric( $step ) && (int) $step > 0 ) {
		$st       = (int) $step;
		$base_sec = $min ? cf7_time_field_to_seconds( $min ) : 0;
		$delta    = $vs - $base_sec;
		if ( $delta < 0 || ( $delta % $st ) !== 0 ) {
			$result->invalidate( $tag, wpcf7_get_message( 'invalid_time' ) );
		}
	}

	return $result;
}
add_filter( 'wpcf7_validate_time', 'cf7_time_field_validate', 10, 2 );
add_filter( 'wpcf7_validate_time*', 'cf7_time_field_validate', 10, 2 );
