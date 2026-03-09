<?php
/**
 * ELB Astroanalyses theme functions and definitions.
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ELB_ASTRO_VERSION', '1.0.0' );
define( 'ELB_ASTRO_DIR', get_template_directory() );
define( 'ELB_ASTRO_URI', get_template_directory_uri() );

require_once ELB_ASTRO_DIR . '/inc/customizer.php';

/**
 * Enqueue scripts and styles.
 */
function elb_astro_scripts_styles() {
	wp_enqueue_style(
		'elb-astro-google-fonts',
		'https://fonts.googleapis.com/css2?family=Baskervville:ital@0;1&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'elb-astro-main',
		ELB_ASTRO_URI . '/assets/css/main.css',
		array( 'elb-astro-google-fonts' ),
		ELB_ASTRO_VERSION
	);
	wp_enqueue_script(
		'elb-astro-theme',
		ELB_ASTRO_URI . '/assets/js/theme.js',
		array(),
		ELB_ASTRO_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'elb_astro_scripts_styles' );

/**
 * Register navigation menus.
 */
function elb_astro_register_menus() {
	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'elb-astro' ),
		)
	);
}
add_action( 'after_setup_theme', 'elb_astro_register_menus' );

/**
 * Theme setup.
 */
function elb_astro_setup() {
	load_theme_textdomain( 'elb-astro', ELB_ASTRO_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 80,
		'flex-height' => true,
		'flex-width'  => true,
	) );
}
add_action( 'after_setup_theme', 'elb_astro_setup' );

/**
 * Add body classes for front page sections.
 */
function elb_astro_body_class( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'front-page';
	}
	return $classes;
}
add_filter( 'body_class', 'elb_astro_body_class' );

/**
 * Handle fallback contact form submission (when CF7 is not active).
 */
function elb_astro_contact_fallback_handler() {
	if ( ! isset( $_POST['elb_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['elb_contact_nonce'] ) ), 'elb_contact_fallback' ) ) {
		wp_safe_redirect( home_url( '/#contact' ) );
		exit;
	}
	$to      = get_option( 'admin_email' );
	$subject = sprintf(
		/* translators: 1: prénom, 2: nom */
		__( 'Nouvelle demande de consultation - %1$s %2$s', 'elb-astro' ),
		isset( $_POST['prenom'] ) ? sanitize_text_field( wp_unslash( $_POST['prenom'] ) ) : '',
		isset( $_POST['nom'] ) ? sanitize_text_field( wp_unslash( $_POST['nom'] ) ) : ''
	);
	$body = sprintf(
		"Prénom: %s\nNom: %s\nEmail: %s\nChoix de séance: %s\nLieu de naissance: %s\nDate: %s\nHeure: %s\nCommentaire: %s",
		isset( $_POST['prenom'] ) ? sanitize_text_field( wp_unslash( $_POST['prenom'] ) ) : '',
		isset( $_POST['nom'] ) ? sanitize_text_field( wp_unslash( $_POST['nom'] ) ) : '',
		isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		isset( $_POST['seance'] ) ? sanitize_text_field( wp_unslash( $_POST['seance'] ) ) : '',
		isset( $_POST['lieu'] ) ? sanitize_text_field( wp_unslash( $_POST['lieu'] ) ) : '',
		isset( $_POST['date_naissance'] ) ? sanitize_text_field( wp_unslash( $_POST['date_naissance'] ) ) : '',
		isset( $_POST['heure_naissance'] ) ? sanitize_text_field( wp_unslash( $_POST['heure_naissance'] ) ) : '',
		isset( $_POST['commentaire'] ) ? sanitize_textarea_field( wp_unslash( $_POST['commentaire'] ) ) : ''
	);
	wp_mail( $to, $subject, $body );
	wp_safe_redirect( home_url( '/#contact?sent=1' ) );
	exit;
}
add_action( 'admin_post_nopriv_elb_contact_fallback', 'elb_astro_contact_fallback_handler' );
add_action( 'admin_post_elb_contact_fallback', 'elb_astro_contact_fallback_handler' );

/**
 * Fallback menu when no menu is assigned (used in header.php).
 *
 * @param array $args Optional. wp_nav_menu arguments. Uses 'menu_id' and 'menu_class' if provided.
 */
function elb_astro_fallback_menu( $args = array() ) {
	$home    = home_url( '/' );
	$blog_id = (int) get_option( 'page_for_posts' );
	$blog_url = $blog_id ? get_permalink( $blog_id ) : $home;
	$menu_id = isset( $args['menu_id'] ) ? $args['menu_id'] : 'primary-menu';
	$menu_class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'nav-menu';
	?>
	<ul class="<?php echo esc_attr( $menu_class ); ?>" id="<?php echo esc_attr( $menu_id ); ?>">
		<li><a href="<?php echo esc_url( $home ); ?>#accueil"><?php esc_html_e( 'Accueil', 'elb-astro' ); ?></a></li>
		<li><a href="<?php echo esc_url( $home ); ?>#approche"><?php esc_html_e( 'À propos', 'elb-astro' ); ?></a></li>
		<li><a href="<?php echo esc_url( $home ); ?>#etude-du-theme"><?php esc_html_e( 'Consultation', 'elb-astro' ); ?></a></li>
		<li><a href="<?php echo esc_url( $home ); ?>#contact"><?php esc_html_e( 'Contact', 'elb-astro' ); ?></a></li>
		<li><a href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'Blog', 'elb-astro' ); ?></a></li>
	</ul>
	<?php
}
