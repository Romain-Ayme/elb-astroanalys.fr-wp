<?php
/**
 * Crée automatiquement le formulaire Contact Form 7 du thème (une seule fois),
 * à partir de inc/cf7-contact-form-template.html.
 *
 * @package ELB_Astroanalyses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ID du formulaire CF7 créé par le thème (option wp_options).
 */
function elb_astro_get_default_cf7_form_id() {
	return (int) get_option( 'elb_astro_default_cf7_form_id', 0 );
}

/**
 * Indique si le formulaire par défaut existe encore.
 *
 * @return bool
 */
function elb_astro_has_default_cf7_form() {
	$id = elb_astro_get_default_cf7_form_id();
	return $id > 0 && get_post( $id ) && get_post_type( $id ) === 'wpcf7_contact_form';
}

/**
 * Shortcode prêt à coller (pour la page d’accueil ou le customizer).
 *
 * @return string Ex. [contact-form-7 id="12" title="..."] ou chaîne vide.
 */
function elb_astro_default_cf7_shortcode() {
	if ( ! elb_astro_has_default_cf7_form() || ! function_exists( 'wpcf7_contact_form_tag_func' ) ) {
		return '';
	}
	$id    = elb_astro_get_default_cf7_form_id();
	$title = get_the_title( $id );
	return sprintf( '[contact-form-7 id="%d" title="%s"]', $id, esc_attr( $title ) );
}

/**
 * Corps du formulaire (HTML + balises CF7), sans le commentaire d’en-tête du fichier modèle.
 *
 * @return string
 */
function elb_astro_get_cf7_default_form_markup() {
	$path = ELB_ASTRO_DIR . '/inc/cf7-contact-form-template.html';
	if ( ! is_readable( $path ) ) {
		return '';
	}
	$raw = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$form = preg_replace( '/^\s*<!--[\s\S]*?-->\s*/u', '', $raw );
	return trim( (string) $form );
}

/**
 * Crée le formulaire CF7 si besoin (Contact Form 7 actif + pas de formulaire valide enregistré).
 *
 * @return void
 */
function elb_astro_create_default_cf7_form_if_needed() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}
	if ( elb_astro_has_default_cf7_form() ) {
		return;
	}

	$form_markup = elb_astro_get_cf7_default_form_markup();
	if ( $form_markup === '' ) {
		return;
	}

	$contact_form = WPCF7_ContactForm::get_template(
		array(
			'locale' => determine_locale(),
		)
	);

	$contact_form->set_title( __( 'Formulaire de contact ELB', 'elb-astro' ) );

	$mail = $contact_form->prop( 'mail' );
	if ( ! is_array( $mail ) ) {
		$mail = array();
	}

	$mail['subject'] = sprintf(
		/* translators: %s: balise CF7 du titre du site */
		__( '[%s] Nouvelle demande de contact', 'elb-astro' ),
		'[_site_title]'
	);
	$mail['body']    = implode(
		"\n",
		array(
			__( 'Prénom:', 'elb-astro' ) . ' [first-name]',
			__( 'Nom:', 'elb-astro' ) . ' [last-name]',
			__( 'Email:', 'elb-astro' ) . ' [your-email]',
			__( 'Ville de naissance:', 'elb-astro' ) . ' [birth-city]',
			__( 'Pays de naissance:', 'elb-astro' ) . ' [birth-country]',
			__( 'Date de naissance:', 'elb-astro' ) . ' [birth-date]',
			__( 'Heure de naissance:', 'elb-astro' ) . ' [birth-time]',
			'',
			__( 'Message :', 'elb-astro' ),
			'[your-message]',
			'',
			'-- ',
			sprintf(
				/* translators: %s: balise CF7 email expéditeur */
				__( 'Répondre à : %s', 'elb-astro' ),
				'[your-email]'
			),
		)
	);
	$mail['recipient']           = '[_site_admin_email]';
	$mail['additional_headers']  = 'Reply-To: [your-email]';
	$mail['exclude_blank']       = true;

	$contact_form->set_properties(
		array(
			'form' => $form_markup,
			'mail' => $mail,
		)
	);

	$contact_form->save();
	$post_id = (int) $contact_form->id();
	if ( $post_id > 0 ) {
		update_option( 'elb_astro_default_cf7_form_id', $post_id );
	}
}

/**
 * À l’activation du thème (admin connecté).
 */
function elb_astro_cf7_seed_after_theme_switch() {
	elb_astro_create_default_cf7_form_if_needed();
}
add_action( 'after_switch_theme', 'elb_astro_cf7_seed_after_theme_switch' );

/**
 * Première visite du tableau de bord : crée le formulaire si CF7 vient d’être installé.
 */
function elb_astro_cf7_seed_on_admin_init() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	elb_astro_create_default_cf7_form_if_needed();
}
add_action( 'admin_init', 'elb_astro_cf7_seed_on_admin_init', 20 );

/**
 * Avis admin : rappel du shortcode une fois le formulaire créé (une fois par utilisateur).
 */
function elb_astro_cf7_admin_notice_shortcode() {
	if ( ! current_user_can( 'manage_options' ) || ! elb_astro_has_default_cf7_form() ) {
		return;
	}
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}
	$dismissed = get_user_meta( get_current_user_id(), 'elb_astro_cf7_notice_dismissed', true );
	if ( $dismissed ) {
		return;
	}
	$shortcode = elb_astro_default_cf7_shortcode();
	if ( $shortcode === '' ) {
		return;
	}
	?>
	<div class="notice notice-info is-dismissible" data-elb-cf7-notice="1">
		<p>
			<strong><?php esc_html_e( 'ELB Astroanalyses', 'elb-astro' ); ?></strong> —
			<?php esc_html_e( 'Le formulaire de contact par défaut est prêt. Insérez ce shortcode dans la section Contact de votre page d’accueil :', 'elb-astro' ); ?>
		</p>
		<p><code style="user-select: all;"><?php echo esc_html( $shortcode ); ?></code></p>
		<?php
		$time_plugin = 'cf7-time-field/cf7-time-field.php';
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		if ( ! is_plugin_active( $time_plugin ) ) {
			?>
			<p>
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %s: nom du plugin */
						__( 'Pour le champ « Heure de naissance », activez l’extension recommandée %s.', 'elb-astro' ),
						'<strong>CF7 Time Field</strong>'
					)
				);
				?>
			</p>
			<?php
		}
		?>
	</div>
	<script>
	(function(){
		document.addEventListener('click', function(e) {
			var n = e.target.closest('.notice[data-elb-cf7-notice] .notice-dismiss');
			if (!n) return;
			var xhr = new XMLHttpRequest();
			xhr.open('POST', '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>');
			xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
			xhr.send('action=elb_astro_dismiss_cf7_notice&nonce=<?php echo esc_js( wp_create_nonce( 'elb_astro_dismiss_cf7' ) ); ?>');
		});
	})();
	</script>
	<?php
}
add_action( 'admin_notices', 'elb_astro_cf7_admin_notice_shortcode' );

/**
 * AJAX : masquer l’avis shortcode CF7.
 */
function elb_astro_dismiss_cf7_notice_ajax() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'elb_astro_dismiss_cf7' ) ) {
		wp_die( '', 403 );
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '', 403 );
	}
	update_user_meta( get_current_user_id(), 'elb_astro_cf7_notice_dismissed', '1' );
	wp_send_json_success();
}
add_action( 'wp_ajax_elb_astro_dismiss_cf7_notice', 'elb_astro_dismiss_cf7_notice_ajax' );
