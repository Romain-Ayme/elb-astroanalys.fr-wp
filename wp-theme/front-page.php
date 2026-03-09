<?php
/**
 * Front Page template — design Figma Astro.
 * Les textes des sections sont modifiables via Apparence → Personnaliser → Contenu de la page d'accueil.
 *
 * @package ELB_Astroanalyses
 */

get_header();

$defaults = elb_astro_get_section_defaults();
$hero_quote    = get_theme_mod( 'elb_astro_hero_quote', $defaults['hero_quote'] );
$approche      = get_theme_mod( 'elb_astro_approche', $defaults['approche'] );
$etude         = get_theme_mod( 'elb_astro_etude', $defaults['etude'] );
$apropos_sub   = get_theme_mod( 'elb_astro_apropos_subtitle', $defaults['apropos_subtitle'] );
$apropos       = get_theme_mod( 'elb_astro_apropos', $defaults['apropos'] );
$contact_email = get_theme_mod( 'elb_astro_contact_email', $defaults['contact_email'] );
$contact_msg   = get_theme_mod( 'elb_astro_contact_message', $defaults['contact_message'] );
?>

<main id="main" class="site-main front-page-main">

	<!-- Section Hero / Accueil -->
	<section id="accueil" class="front-section section-hero">
		<div class="section-inner section-hero-inner">
			<div class="hero-quote">
				<blockquote class="hero-quote-text">
					<?php echo wp_kses_post( nl2br( esc_html( $hero_quote ) ) ); ?>
				</blockquote>
			</div>
			<div class="hero-image-wrap">
				<img src="<?php echo esc_url( ELB_ASTRO_URI . '/assets/images/hero.png' ); ?>" alt="" class="hero-image" width="600" height="600" loading="eager">
			</div>
		</div>
	</section>

	<!-- Bande violette de séparation -->
	<div class="section-band section-band-violet" aria-hidden="true"></div>

	<!-- Section L'approche proposée -->
	<section id="approche" class="front-section section-approche">
		<div class="section-inner section-approche-inner">
			<div class="section-approche-content">
				<?php echo wpautop( esc_html( $approche ) ); ?>
			</div>
		</div>
	</section>

	<!-- Section Étude du thème -->
	<section id="etude-du-theme" class="front-section section-etude">
		<div class="section-inner section-etude-inner">
			<h2 class="section-title section-title-light"><?php esc_html_e( 'Etude du thème', 'elb-astro' ); ?></h2>
			<div class="section-title-lines" aria-hidden="true"></div>
			<div class="section-etude-content">
				<?php echo wpautop( wp_kses_post( $etude ) ); ?>
			</div>
		</div>
	</section>

	<!-- Section À propos -->
	<section id="a-propos" class="front-section section-apropos">
		<div class="section-inner section-apropos-inner">
			<h2 class="section-title section-title-dark"><?php esc_html_e( 'à Propos', 'elb-astro' ); ?></h2>
			<div class="section-title-lines" aria-hidden="true"></div>
			<div class="section-apropos-content">
				<?php if ( $apropos_sub ) : ?>
					<p class="section-apropos-subtitle"><?php echo esc_html( $apropos_sub ); ?></p>
				<?php endif; ?>
				<?php echo wpautop( esc_html( $apropos ) ); ?>
			</div>
		</div>
	</section>

	<!-- Section Contact -->
	<section id="contact" class="front-section section-contact">
		<div class="section-inner section-contact-inner">
			<h2 class="section-title section-title-light"><?php esc_html_e( 'Contact', 'elb-astro' ); ?></h2>
			<div class="section-title-lines" aria-hidden="true"></div>
			<p class="section-contact-email">
				<?php esc_html_e( 'Email :', 'elb-astro' ); ?> <a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a><br>
				<?php echo esc_html( $contact_msg ); ?>
			</p>
			<div class="section-contact-form-wrap">
				<?php
				if ( shortcode_exists( 'contact-form-7' ) ) {
					echo do_shortcode( '[contact-form-7 id="1" title="Formulaire de contact"]' );
				} else {
					get_template_part( 'template-parts/contact-form-fallback' );
				}
				?>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
