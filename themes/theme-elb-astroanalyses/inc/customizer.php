<?php
/**
 * Customizer — textes modifiables des sections de la page d'accueil.
 *
 * @package ELB_Astroanalys
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retourne les textes par défaut des sections.
 *
 * @return array
 */
function elb_astro_get_section_defaults() {
	return array(
		'hero_quote' => '"Sur le mont Shabati, le quinzième jour, Vénus a disparu à l\'ouest pour trois jours. Puis le dix-huitième jour, elle devint visible à l\'est. Le printemps va fleurir, Adad apportera la pluie et Ea ses crues. Le roi enverra des messages de réconciliation…

Tablette de Vénus d\'Ammisaduqa . Enuma Anu Enlil - 1700 avant notre ère"',

		'approche' => "L'approche proposée ici est une analyse stratégique de la carte du thème natal établie selon les principes de l'astrologie occidentale.

Sur la bande zodiacale divisée en douze signes égaux, se place, à partir du moment de la naissance, le degré qui se lève, l'Ascendant, celui qui culmine, le Milieu du ciel.

En croisant leurs axes, apparaissent les quatre quadrants qui donnent les grandes tendances selon leur occupation dans la carte. Avec les deux axes complémentaires se mettent en place les douze secteurs de vie où la scène va se jouer.

Sur cette trame, planètes et étoiles apparaissent et les espaces qui les séparent s'interprètent selon des rapports harmoniques.

Se liant, s'opposant, s'affrontant, elles s'organisent et forment une figure singulière qui peut être lue comme un script céleste, gérant l'organisation et le fonctionnement de la psyché du sujet.

Selon les signes occupés, la force ou la faiblesse qu'elles y trouvent, à partir des liens qu'elles nouent entre elles ou des conflits qui les séparent, des alliances vont se créer, des contrats s'établir, des rivalités et des contraintes s'installer.

Devenues personnages d'un scénario en devenir, planètes et étoiles sont à comprendre du point de vue du sujet qu'elles incarnent et de celui de leur propre dynamique et de leur propre économie dans la structure du groupe à l'oeuvre.

Pour maintenir sa cohésion, tenter de développer un idéal commun, le groupe interne impose à ses sujets contraintes psychiques, renoncements, abandon des idéaux personnels, limites nécessaires à son fonctionnement.

Au fil du temps, les acteurs en présence vont mettre en scène des séquences de vie favorisant certaines parts ou en écartant d'autres du jeu, chacun devenant tour à tour le meneur de cet attelage invisible mais toujours manifeste.

La carte du thème natal peut ainsi devenir une grille de lecture de l'histoire qui va se jouer.

Sa connaissance permet l'ouverture d'un champ de possibles dans les différents secteurs de la vie, dénouant les tensions, mettant en lumière des parts délaissées, impulsant une dynamique nouvelle.

Cet ordre interne va se retrouver dans l'espace externe, déterminant nos relations aux autres et impactant la vie sociale, affective ou professionnelle et de l'évolution du scénario il s'en suivra un rapport au monde facilité.",

		'etude' => "Selon la démarche évoquée, l'étude technique du thème comprend l'analyse des dominantes, secteurs de vie, condition des planètes, dynamique des âges de la vie, moments clés, scénario à l'œuvre, évolution du thème au cours du temps.

<strong>Directions symboliques et secondaires.</strong>
Si les premières permettent une vision rapide du déroulement de la vie avec un calcul de progression d'un degré/un an, les directions secondaires, qu'il convient de suivre sur les éphémérides, offrent un fil de vie sur la base d'un jour/un an. En consultant les aspects qui précédent et suivent la naissance, les mouvements direct ou rétrogrades des planètes, les aspects qui se forment ou se défont, on peut apprécier l'ambiance de la gestation, de la naissance et du développement, comprendre les opportunités et les obstacles qui vont se présenter pour mieux les saisir ou les surmonter.

<strong>Révolution solaire</strong>
Thème établi pour le retour du soleil à sa position d'origine autour de la date anniversaire. Il est étudié pour comprendre l'année en cours en tant que telle et en considérant l'évolution des aspects mais également en rapport avec le thème natal.

<strong>Profections</strong>
La progression à partir du thème natal se fait en avançant les positions de 30° par an. Avec la progression de l'Ascendant, on obtient le maître de l'année qui sera pris en compte dans la révolution solaire pour le calcul des périodes. Les profections de la lune et de l'ascendant sont particulièrement observées même si on place les autres planètes.

<strong>Transits planétaires</strong>
Passage des corps célestes pour une date donnée sur les points du thème natal. On retient les différents aspects: conjonction, carré, trigone, sextile et plus particulièrement les transits avec rétrogradation sur le point considéré qui présentent trois passages.",

		'apropos_subtitle' => "Ceux qui m'ont enseigné",

		'apropos' => "L'étude, d'abord livresque, débutée à la fin des années 1960 en pleine effervescence de la recherche astrologique devient pratique avec la rencontre de Paula Ricart auprès de laquelle je découvrais les apports des astrologues traditionnels et des novateurs en plein affrontement. Son esprit rigoureux et les observations inlassables sur les effets des mouvements du ciel marqueront mon approche des diverses techniques abordées.

Je lui dois ma rencontre avec Robert Tharé, alliant une puissance d'analyse avec une intuition éclairée et livrant toujours sa synthèse à partir d'une intime conviction. Sa culture astrologique, médicale et spirituelle faisait de lui un véritable thérapeute et montrait la voie de la consultation comme soin. L'approche de la psychanalyse commencée parallèlement trouvera une suite plus tard par le suivi d'une formation libre avec Marcel Thaon et Guy Gimenez de l'université d'Aix-Marseille et l'entrée en analyse qui s'en suivra.

Plus tard, la rencontre avec Giuseppe Bezza et l'astrologie classique fût, selon ses termes, une entrée dans la profondeur de l'astrologie. Proposant une analyse tirée directement des mouvements du ciel sans autre appui que la seule condition des corps célestes. L'analyse minutieuse de leur état permettait l'interprétation directe de leur comportement.

Je garde en mémoire les longues séances autour de la recherche des qualités de l'âme ou de l'évaluation du Rex et Miles, rang accordé aux planètes dominantes, le Rex pour son pouvoir légitime et le Miles pour son rôle exécutif. De leur entente ou de leur rivalité pouvant conduire à la mutinerie, dépendait la dynamique du thème. Ces pratiques confortaient une approche des planètes en tant que personnages et l'intérêt de comprendre la stratégie à l'œuvre. C'est cette démarche qui est privilégiée dans les analyses proposées.",

		'contact_email'   => 'contact@elb-astroanalys.fr',
		'contact_message' => 'Réponse sous 3 jours',
	);
}

/**
 * Enregistre les réglages et contrôles du Customizer.
 *
 * @param WP_Customize_Manager $wp_customize
 */
function elb_astro_customize_register( $wp_customize ) {
	$defaults = elb_astro_get_section_defaults();

	// Panel « Contenu page d'accueil »
	$wp_customize->add_panel(
		'elb_astro_front_page',
		array(
			'title'       => __( 'Contenu de la page d\'accueil', 'elb-astro' ),
			'description' => __( 'Modifiez les textes des sections affichées sur la page d\'accueil.', 'elb-astro' ),
			'priority'    => 30,
		)
	);

	// Section Hero
	$wp_customize->add_section(
		'elb_astro_hero',
		array(
			'title'    => __( 'Hero — Citation', 'elb-astro' ),
			'panel'    => 'elb_astro_front_page',
			'priority' => 10,
		)
	);
	$wp_customize->add_setting(
		'elb_astro_hero_quote',
		array(
			'default'           => $defaults['hero_quote'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'elb_astro_hero_quote',
		array(
			'label'   => __( 'Citation (bloc gauche)', 'elb-astro' ),
			'section' => 'elb_astro_hero',
			'type'    => 'textarea',
			'rows'    => 8,
		)
	);

	// Section L'approche proposée
	$wp_customize->add_section(
		'elb_astro_approche',
		array(
			'title'    => __( 'Section L\'approche proposée', 'elb-astro' ),
			'panel'    => 'elb_astro_front_page',
			'priority' => 20,
		)
	);
	$wp_customize->add_setting(
		'elb_astro_approche',
		array(
			'default'           => $defaults['approche'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'elb_astro_approche',
		array(
			'label'   => __( 'Texte de la section', 'elb-astro' ),
			'section' => 'elb_astro_approche',
			'type'    => 'textarea',
			'rows'    => 18,
		)
	);

	// Section Étude du thème
	$wp_customize->add_section(
		'elb_astro_etude',
		array(
			'title'    => __( 'Section Étude du thème', 'elb-astro' ),
			'panel'    => 'elb_astro_front_page',
			'priority' => 30,
		)
	);
	$wp_customize->add_setting(
		'elb_astro_etude',
		array(
			'default'           => $defaults['etude'],
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'elb_astro_etude',
		array(
			'label'       => __( 'Texte de la section', 'elb-astro' ),
			'description' => __( 'Vous pouvez utiliser &lt;strong&gt; pour les sous-titres (ex. Directions symboliques, Révolution solaire).', 'elb-astro' ),
			'section'     => 'elb_astro_etude',
			'type'        => 'textarea',
			'rows'        => 18,
		)
	);

	// Section À propos
	$wp_customize->add_section(
		'elb_astro_apropos',
		array(
			'title'    => __( 'Section À propos', 'elb-astro' ),
			'panel'    => 'elb_astro_front_page',
			'priority' => 40,
		)
	);
	$wp_customize->add_setting(
		'elb_astro_apropos_subtitle',
		array(
			'default'           => $defaults['apropos_subtitle'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'elb_astro_apropos_subtitle',
		array(
			'label'   => __( 'Sous-titre', 'elb-astro' ),
			'section' => 'elb_astro_apropos',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'elb_astro_apropos',
		array(
			'default'           => $defaults['apropos'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'elb_astro_apropos',
		array(
			'label'   => __( 'Texte de la section', 'elb-astro' ),
			'section' => 'elb_astro_apropos',
			'type'    => 'textarea',
			'rows'    => 14,
		)
	);

	// Section Contact
	$wp_customize->add_section(
		'elb_astro_contact',
		array(
			'title'    => __( 'Section Contact', 'elb-astro' ),
			'panel'    => 'elb_astro_front_page',
			'priority' => 50,
		)
	);
	$wp_customize->add_setting(
		'elb_astro_contact_email',
		array(
			'default'           => $defaults['contact_email'],
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'elb_astro_contact_email',
		array(
			'label'   => __( 'Adresse email affichée', 'elb-astro' ),
			'section' => 'elb_astro_contact',
			'type'    => 'email',
		)
	);
	$wp_customize->add_setting(
		'elb_astro_contact_message',
		array(
			'default'           => $defaults['contact_message'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'elb_astro_contact_message',
		array(
			'label'   => __( 'Message sous l\'email (ex. Réponse sous 3 jours)', 'elb-astro' ),
			'section' => 'elb_astro_contact',
			'type'    => 'text',
		)
	);

	// Section Pied de page
	$wp_customize->add_section(
		'elb_astro_footer',
		array(
			'title'       => __( 'Pied de page', 'elb-astro' ),
			'description' => __( 'Texte affiché en bas du site. {year} = année en cours, {site} = titre du site. Le menu des liens (Mentions légales…) se règle dans Apparence → Menus (emplacement « Menu du pied de page »).', 'elb-astro' ),
			'priority'    => 40,
		)
	);
	$wp_customize->add_setting(
		'elb_astro_footer_text',
		array(
			'default'           => '© {year} {site}. Tous droits réservés.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'elb_astro_footer_text',
		array(
			'label'   => __( 'Texte de copyright', 'elb-astro' ),
			'section' => 'elb_astro_footer',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'elb_astro_footer_credit',
		array(
			'default'           => 'Fait par <a href="https://romain-ay.me" target="_blank" rel="noopener noreferrer">Romain AYME</a>',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'elb_astro_footer_credit',
		array(
			'label'       => __( 'Ligne de crédit (liens HTML autorisés, vide = masquée)', 'elb-astro' ),
			'section'     => 'elb_astro_footer',
			'type'        => 'textarea',
			'rows'        => 3,
		)
	);

	// Commentaires : interrupteur global.
	$wp_customize->add_section(
		'elb_astro_comments',
		array(
			'title'    => __( 'Commentaires', 'elb-astro' ),
			'priority' => 41,
		)
	);
	$wp_customize->add_setting(
		'elb_astro_comments_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'elb_astro_comments_enabled',
		array(
			'label'       => __( 'Activer les commentaires sur les articles', 'elb-astro' ),
			'description' => __( 'Décoché : le formulaire et les commentaires existants sont masqués sur tout le site et plus aucun commentaire ne peut être envoyé.', 'elb-astro' ),
			'section'     => 'elb_astro_comments',
			'type'        => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'elb_astro_customize_register' );

/**
 * Commentaires activés ? (réglage du personnalisateur, activé par défaut)
 *
 * @return bool
 */
function elb_astro_comments_enabled() {
	return (bool) get_theme_mod( 'elb_astro_comments_enabled', true );
}

/**
 * Si désactivés : fermeture des commentaires/pings, aucun commentaire affiché.
 */
function elb_astro_maybe_disable_comments() {
	if ( elb_astro_comments_enabled() ) {
		return;
	}
	add_filter( 'comments_open', '__return_false', 20 );
	add_filter( 'pings_open', '__return_false', 20 );
	add_filter( 'comments_array', '__return_empty_array', 20 );
	add_filter( 'get_comments_number', '__return_zero', 20 );
}
add_action( 'wp_loaded', 'elb_astro_maybe_disable_comments', 20 );
