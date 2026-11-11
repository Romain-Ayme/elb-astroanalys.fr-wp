<?php
/**
 * Tests de elb_astro_migrate_section_attrs() (anciens attributs hex → slugs de palette).
 *
 * Usage (dans le conteneur wp-env cli) : wp eval-file test-section-migration.php
 * Sort avec le code 1 si une assertion échoue.
 *
 * @package ELB_Astroanalyses
 */

$elb_failures = 0;
$elb_passes   = 0;

$elb_assert = static function ( $label, $actual, $expected ) use ( &$elb_failures, &$elb_passes ) {
	if ( $actual === $expected ) {
		++$elb_passes;
		WP_CLI::log( "PASS  $label" );
		return;
	}
	++$elb_failures;
	WP_CLI::log( "FAIL  $label\n      expected: " . var_export( $expected, true ) . "\n      actual:   " . var_export( $actual, true ) );
};

if ( ! function_exists( 'elb_astro_migrate_section_attrs' ) ) {
	WP_CLI::error( 'elb_astro_migrate_section_attrs() is not defined' );
}

$m = 'elb_astro_migrate_section_attrs';

// Bande du titre.
$r = $m( array( 'titleBgColor' => '#3a2750' ) );
$elb_assert( 'titleBgColor #3a2750 → titleBandColor violet', $r['titleBandColor'] ?? null, 'violet' );
$elb_assert( 'titleBgColor removed', array_key_exists( 'titleBgColor', $r ), false );
$elb_assert( 'no customTitleBandColor when slug found', array_key_exists( 'customTitleBandColor', $r ), false );

$r = $m( array( 'titleBgColor' => '#3A2750' ) );
$elb_assert( 'case-insensitive match', $r['titleBandColor'] ?? null, 'violet' );

$r = $m( array( 'titleBgColor' => '#abcdef' ) );
$elb_assert( 'unknown titleBgColor → customTitleBandColor', $r['customTitleBandColor'] ?? null, '#abcdef' );
$elb_assert( 'unknown titleBgColor → no titleBandColor', array_key_exists( 'titleBandColor', $r ), false );

// Texte du contenu.
$r = $m( array( 'contentTextColor' => '#e1dda8' ) );
$elb_assert( 'contentTextColor #e1dda8 → textColor jaune-pale', $r['textColor'] ?? null, 'jaune-pale' );
$elb_assert( 'contentTextColor removed', array_key_exists( 'contentTextColor', $r ), false );
$elb_assert( 'no style key when slug found', array_key_exists( 'style', $r ), false );

$r = $m( array( 'contentTextColor' => '#010203' ) );
$elb_assert( 'unknown contentTextColor → style.color.text', $r['style']['color']['text'] ?? null, '#010203' );

// Texte du titre.
$r = $m( array( 'titleTextColor' => '#cec440' ) );
$elb_assert( 'titleTextColor #cec440 → titleColor jaune-vif', $r['titleColor'] ?? null, 'jaune-vif' );
$elb_assert( 'titleTextColor removed', array_key_exists( 'titleTextColor', $r ), false );

$r = $m( array( 'titleTextColor' => '#123456' ) );
$elb_assert( 'unknown titleTextColor → customTitleColor', $r['customTitleColor'] ?? null, '#123456' );
$elb_assert( 'unknown titleTextColor → no titleColor', array_key_exists( 'titleColor', $r ), false );

// Doublon de palette (#999449 = fond et texte-clair) : premier slug dans l'ordre de la palette.
$r = $m( array( 'titleTextColor' => '#999449' ) );
$elb_assert( '#999449 → first palette slug (fond)', $r['titleColor'] ?? null, 'fond' );

// Fond de section (support natif).
$r = $m( array( 'style' => array( 'color' => array( 'background' => '#3a2750' ) ) ) );
$elb_assert( 'style.color.background #3a2750 → backgroundColor violet', $r['backgroundColor'] ?? null, 'violet' );
$elb_assert( 'style key dropped when empty', array_key_exists( 'style', $r ), false );

$r = $m(
	array(
		'style' => array(
			'color'   => array( 'background' => '#3a2750' ),
			'spacing' => array( 'padding' => array( 'top' => '1rem' ) ),
		),
	)
);
$elb_assert( 'other style keys kept', $r['style'] ?? null, array( 'spacing' => array( 'padding' => array( 'top' => '1rem' ) ) ) );

$r = $m( array( 'style' => array( 'color' => array( 'background' => '#fafafa' ) ) ) );
$elb_assert( 'unknown background hex kept in style', $r, array( 'style' => array( 'color' => array( 'background' => '#fafafa' ) ) ) );

// Valeurs vides / invalides : ancienne clé supprimée, rien d'autre.
$r = $m( array( 'titleBgColor' => '', 'titleTextColor' => 'red', 'contentTextColor' => '' ) );
$elb_assert( 'empty/invalid old values dropped', $r, array() );

// Clés sans rapport intactes.
$unrelated = array(
	'anchor'  => 'etude-du-theme',
	'title'   => 'Étude du thème',
	'variant' => 'light',
	'lines'   => false,
	'tagName' => 'h3',
);
$elb_assert( 'unrelated keys untouched', $m( $unrelated ), $unrelated );

// Cas réels de l'accueil.
$real = array(
	'anchor'           => 'etude-du-theme',
	'title'            => 'Étude du thème',
	'titleBgColor'     => '#3a2750',
	'titleTextColor'   => '#cec440',
	'contentTextColor' => '#e1dda8',
	'style'            => array( 'color' => array( 'background' => '#3a2750' ) ),
);
$elb_assert(
	'real section (étude du thème)',
	$m( $real ),
	array(
		'anchor'          => 'etude-du-theme',
		'title'           => 'Étude du thème',
		'titleBandColor'  => 'violet',
		'titleColor'      => 'jaune-vif',
		'textColor'       => 'jaune-pale',
		'backgroundColor' => 'violet',
	)
);

// Idempotence.
$samples = array(
	$real,
	array( 'titleBgColor' => '#abcdef', 'titleTextColor' => '#123456', 'contentTextColor' => '#010203' ),
	array( 'title' => 'ASTROANALYSE', 'titleBgColor' => '#3a2750', 'titleTextColor' => '#999449', 'contentTextColor' => '#3a2750' ),
	$unrelated,
	array(),
);
foreach ( $samples as $i => $sample ) {
	$once = $m( $sample );
	$elb_assert( "idempotent #$i", $m( $once ), $once );
}

WP_CLI::log( "$elb_passes passed, $elb_failures failed" );
if ( $elb_failures > 0 ) {
	WP_CLI::halt( 1 );
}
WP_CLI::success( 'All section migration assertions passed' );
