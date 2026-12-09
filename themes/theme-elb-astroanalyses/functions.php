<?php
/**
 * ELB Astroanalys theme functions and definitions.
 *
 * @package ELB_Astroanalys
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ELB_ASTRO_VERSION', '1.5.20' );
define( 'ELB_ASTRO_DIR', get_template_directory() );
define( 'ELB_ASTRO_URI', get_template_directory_uri() );

require_once ELB_ASTRO_DIR . '/inc/customizer.php';
require_once ELB_ASTRO_DIR . '/inc/section-title.php';
require_once ELB_ASTRO_DIR . '/inc/cf7-default-form.php';
require_once ELB_ASTRO_DIR . '/inc/github-updater.php';
require_once ELB_ASTRO_DIR . '/inc/editor.php';
require_once ELB_ASTRO_DIR . '/inc/colors.php';
require_once ELB_ASTRO_DIR . '/inc/image-tint.php';

/**
 * Contact Form 7 : sans autop, les retours à la ligne du modèle ne deviennent pas des &lt;br&gt;.
 * (Sinon &lt;br&gt; entre label, champs, note d’aide, etc.)
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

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
			'footer'  => __( 'Menu du pied de page', 'elb-astro' ),
		)
	);
}
add_action( 'after_setup_theme', 'elb_astro_register_menus' );

/**
 * One-page menu: make hash-only links point to front page when not on front page.
 * So "Accueil" and "#accueil" work from any page (e.g. Blog, Mentions légales).
 */
function elb_astro_onepage_menu_url( $items, $args ) {
	if ( is_front_page() ) {
		return $items;
	}
	$home = home_url( '/' );
	foreach ( $items as $item ) {
		$url = isset( $item->url ) ? $item->url : '';
		// Lien uniquement ancre (#section) ou chemin relatif /#section → cibler la page d'accueil
		if ( $url === '' || $url[0] === '#' || ( strlen( $url ) > 1 && $url[0] === '/' && $url[1] === '#' ) ) {
			$item->url = $home . ltrim( $url, '/' );
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'elb_astro_onepage_menu_url', 10, 2 );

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

	// Alignements « large » et « pleine largeur » (Groupe, etc.).
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-line-height' );

	// Make Gutenberg previews match the front-end styles.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );
}
add_action( 'after_setup_theme', 'elb_astro_setup' );

/**
 * Register theme blocks.
 *
 * Enregistrement explicite (pas seulement block.json) pour que le script éditeur
 * ait les bonnes dépendances (wp-block-editor, etc.) — sinon le bloc casse dans Gutenberg.
 */
function elb_astro_register_blocks() {
	$deps = array(
		'wp-blocks',
		'wp-element',
		'wp-block-editor',
		'wp-components',
		'wp-i18n',
	);

	$script_path = ELB_ASTRO_DIR . '/assets/js/blocks/section-title.js';
	if ( file_exists( $script_path ) ) {
		wp_register_script(
			'elb-astro-section-title-editor',
			ELB_ASTRO_URI . '/assets/js/blocks/section-title.js',
			$deps,
			ELB_ASTRO_VERSION . '.' . (string) filemtime( $script_path ),
			true
		);

		register_block_type(
			'elb/section-title',
			array(
				'editor_script'   => 'elb-astro-section-title-editor',
				'render_callback' => 'elb_astro_render_section_title_block',
				'supports'        => array(
					'align'  => array( 'wide', 'full' ),
					'anchor' => true,
					'html'   => false,
				),
				'attributes'      => array(
					'anchor'  => array(
						'type'    => 'string',
						'default' => '',
					),
					'title'   => array(
						'type'    => 'string',
						'default' => '',
					),
					'variant' => array(
						'type'    => 'string',
						'default' => 'dark',
					),
					'tagName' => array(
						'type'    => 'string',
						'default' => 'h2',
					),
					'lines'   => array(
						'type'    => 'boolean',
						'default' => true,
					),
				),
			)
		);
	}

	$section_script = ELB_ASTRO_DIR . '/assets/js/blocks/section.js';
	if ( file_exists( $section_script ) ) {
		wp_register_script(
			'elb-astro-section-editor',
			ELB_ASTRO_URI . '/assets/js/blocks/section.js',
			$deps,
			ELB_ASTRO_VERSION . '.' . (string) filemtime( $section_script ),
			true
		);

		register_block_type(
			'elb/section',
			array(
				'title'           => __( 'Section', 'elb-astro' ),
				'category'        => 'design',
				'description'     => __( 'Section pleine largeur avec fond, titre stylé et contenu.', 'elb-astro' ),
				'editor_script'   => 'elb-astro-section-editor',
				'render_callback' => 'elb_astro_render_section_block',
				'supports'        => array(
					'anchor'  => true,
					'html'    => false,
					'color'   => array(
						'background' => true,
						'text'       => false,
					),
					'spacing' => array(
						'padding' => true,
					),
				),
				'attributes'      => array(
					'anchor'  => array(
						'type'    => 'string',
						'default' => '',
					),
					'title'   => array(
						'type'    => 'string',
						'default' => '',
					),
					'variant' => array(
						'type'    => 'string',
						'default' => 'dark',
					),
					'tagName' => array(
						'type'    => 'string',
						'default' => 'h2',
					),
					'lines'   => array(
						'type'    => 'boolean',
						'default' => true,
					),
					'titleBgColor'     => array(
						'type'    => 'string',
						'default' => '',
					),
					'titleTextColor'   => array(
						'type'    => 'string',
						'default' => '',
					),
					'contentTextColor' => array(
						'type'    => 'string',
						'default' => '',
					),
				),
			)
		);
	}
}
add_action( 'init', 'elb_astro_register_blocks' );

/**
 * Rendu serveur du bloc « Titre stylé ».
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Block inner content (vide pour ce bloc).
 * @param WP_Block $block      Instance du bloc (pour id d’ancre, alignement, etc.).
 * @return string
 */
function elb_astro_render_section_title_block( $attributes, $content = '', $block = null ) {
	$attributes = is_array( $attributes ) ? $attributes : array();

	// RichText peut enregistrer du HTML minimal ; on n’affiche que du texte.
	$title   = isset( $attributes['title'] ) ? trim( wp_strip_all_tags( (string) $attributes['title'] ) ) : '';
	$variant = isset( $attributes['variant'] ) ? (string) $attributes['variant'] : 'dark';
	$lines   = isset( $attributes['lines'] ) ? (bool) $attributes['lines'] : true;
	$tagName = isset( $attributes['tagName'] ) ? (string) $attributes['tagName'] : 'h2';

	if ( ! in_array( $variant, array( 'light', 'dark' ), true ) ) {
		$variant = 'dark';
	}
	if ( ! in_array( $tagName, array( 'h2', 'h3', 'h4' ), true ) ) {
		$tagName = 'h2';
	}

	$anchor_raw = isset( $attributes['anchor'] ) ? trim( (string) $attributes['anchor'] ) : '';
	$anchor_id  = $anchor_raw !== '' ? sanitize_title( $anchor_raw ) : '';

	// Sans titre ni ancre : rien à afficher.
	if ( $title === '' && $anchor_id === '' ) {
		return '';
	}

	$wrapper_classes = 'section-title-sides scroll-mt-24';
	if ( $title === '' ) {
		$wrapper_classes .= ' elb-section-title-anchor-only';
	}

	$wrapper_args = array( 'class' => $wrapper_classes );
	if ( $anchor_id !== '' ) {
		// Forcer l’id (liens menu #accueil, #contact, etc.) — ne pas dépendre seulement du contexte $block.
		$wrapper_args['id'] = $anchor_id;
	}

	$wrapper_attrs = '';
	if ( function_exists( 'get_block_wrapper_attributes' ) ) {
		$wrapper_attrs = get_block_wrapper_attributes(
			$wrapper_args,
			$block instanceof WP_Block ? $block : null
		);
	} else {
		$wrapper_attrs = 'class="' . esc_attr( $wrapper_classes . ' wp-block-elb-section-title' ) . '"';
		if ( $anchor_id !== '' ) {
			$wrapper_attrs .= ' id="' . esc_attr( $anchor_id ) . '"';
		}
	}

	// Cible de navigation seule (ancre sans titre visible).
	if ( $title === '' ) {
		return '<div ' . $wrapper_attrs . '></div>';
	}

	$tag         = tag_escape( $tagName );
	$title_class = 'section-title section-title-' . $variant . ' text-2xl md:text-4xl font-bold uppercase whitespace-nowrap';

	$left_right_lines = '';
	if ( $lines ) {
		$left_right_lines = '<div class="section-title-sides-line" aria-hidden="true"></div>';
	}

	$left  = $lines ? $left_right_lines : '';
	$right = $lines ? $left_right_lines : '';

	return sprintf(
		'<div %1$s>%2$s<%3$s class="%4$s">%5$s</%3$s>%6$s</div>',
		$wrapper_attrs,
		$left,
		$tag,
		esc_attr( $title_class ),
		esc_html( $title ),
		$right
	);
}

/**
 * Rendu serveur du bloc « Section » (fond pleine largeur + InnerBlocks).
 *
 * @param array         $attributes Attributs.
 * @param string        $content    HTML des blocs internes.
 * @param WP_Block|null $block      Instance du bloc.
 * @return string
 */
function elb_astro_render_section_block( $attributes, $content = '', $block = null ) {
	// Le fichier inclut fait déjà `return ...`, donc pas besoin de buffer.
	return include ELB_ASTRO_DIR . '/blocks/section/render.php';
}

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
		<li><a href="<?php echo esc_url( $home ); ?>#etude-du-theme"><?php esc_html_e( 'Étude du thème', 'elb-astro' ); ?></a></li>
		<li><a href="<?php echo esc_url( $home ); ?>#a-propos"><?php esc_html_e( 'À propos', 'elb-astro' ); ?></a></li>
		<li><a href="<?php echo esc_url( $home ); ?>#contact"><?php esc_html_e( 'Contact', 'elb-astro' ); ?></a></li>
		<li><a href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'Blog', 'elb-astro' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Blog : la recherche ne porte que sur les articles.
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_search() ) {
			$q->set( 'post_type', 'post' );
		}
	}
);

/**
 * Sous-menu : les catégories d'articles sous l'entrée du menu qui pointe vers le blog.
 */
add_filter(
	'wp_nav_menu_objects',
	function ( $items, $args ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		if ( ! $blog_id || empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
			return $items;
		}
		$parent = 0;
		foreach ( $items as $item ) {
			if ( 'post_type' === $item->type && (int) $item->object_id === $blog_id ) {
				$parent = (int) $item->ID;
				break;
			}
		}
		if ( ! $parent ) {
			return $items;
		}
		$cats = get_categories( array( 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
		$n    = 0;
		foreach ( $cats as $cat ) {
			$items[] = (object) array(
				'ID'               => -1000 - $cat->term_id,
				'db_id'            => -1000 - $cat->term_id,
				'menu_item_parent' => $parent,
				'title'            => $cat->name,
				'url'              => get_category_link( $cat ),
				'target'           => '',
				'attr_title'       => '',
				'description'      => '',
				'classes'          => array( 'menu-item', 'menu-item-category' ),
				'xfn'              => '',
				'type'             => 'taxonomy',
				'object'           => 'category',
				'object_id'        => $cat->term_id,
				'current'          => is_category( $cat->term_id ),
				'current_item_ancestor' => false,
				'current_item_parent'   => false,
				'menu_order'       => 1000 + $n++,
			);
		}
		if ( $n ) {
			foreach ( $items as $item ) {
				if ( (int) $item->ID === $parent ) {
					$item->classes[] = 'menu-item-has-children';
				}
			}
		}
		return $items;
	},
	20,
	2
);
