# Conversion du thème ELB Astroanalyses en thème de blocs (partie 1/3)

Date : 2026-11-11

## Contexte et objectif

Elisabeth (cliente) veut modifier elle-même les couleurs du site en sélectionnant un bloc ou un élément et en changeant la couleur, avec les outils natifs de WordPress. Le thème actuel est un thème classique PHP : couleurs dans des variables Tailwind (`src/input.css`), en-tête et pied de page en PHP, couleurs des blocs `elb/section` en hexadécimal figé. Rien de cela n'est modifiable depuis l'administration.

**Objectif :** convertir le thème en thème de blocs (`theme.json`, modèles et parties HTML, Éditeur de site) pour que toutes les couleurs, la typographie et l'interlignage se règlent par clic, **sans changer l'apparence actuelle du site** (conversion à l'identique, décision validée).

**Critère de réussite principal :** changer le violet dans Apparence → Éditeur → Styles met à jour l'en-tête, les sections, les liens, les boutons et le pied de page. Le même résultat est obtenu depuis le sélecteur de couleur d'un bloc.

## Découpage du projet

| Partie | Contenu | Spec |
|---|---|---|
| 1 | Conversion en thème de blocs | ce document |
| 2 | Formulaire CF7 : fond des champs, case RGPD, migration du formulaire en base (ID 8) | à écrire |
| 3 | Domaine `elb-astroanalys.fr` (thème + base, 35 occurrences), documentation, brouillon de réponse | à écrire |

## Hors périmètre de la partie 1

Case RGPD, habillage des champs CF7, changement de domaine, documentation, hébergement OVH, boîte mail, indexation. Les droits d'Elisabeth sur le menu Apparence sont un prérequis de déploiement, pas du code (voir « Risques »).

## Fondations

### `theme.json` (version 3), source unique

- **Palette**, avec noms français :
  | Slug | Nom | Valeur |
  |---|---|---|
  | `fond` | Fond vert-jaune | `#999449` |
  | `violet` | Violet | `#3a2750` |
  | `violet-formulaire` | Violet du formulaire | `#3c1d60` |
  | `texte-fonce` | Texte foncé | `#320166` |
  | `texte-clair` | Texte clair | `#999449` |
  | `champs` | Fond des champs | `#9d984b` |
  | `citation` | Citation | `#282828` |
  | `pied-de-page` | Pied de page | `#3a2750` |
  | `blanc` | Blanc | `#ffffff` |
  | `jaune-vif` | Jaune vif | `#cec440` |
  | `jaune-pale` | Jaune pâle | `#e1dda8` |
  Les deux derniers sont utilisés par la page d'accueil actuelle et n'existaient pas dans les variables.
- **Typographie :** Baskervville déclarée dans `fontFamilies`, fichier de police embarqué dans le thème (pas de dépendance à Google Fonts). Interlignage activé (`typography.lineHeight: true`).
- **Mise en page :** `contentSize` 1210px (ancien `--max-width`), `wideSize` cohérent.
- **Styles globaux :** fond, couleur du texte, liens, titres, boutons, citations, reprenant les règles actuelles de `input.css`.

### Modèles et parties

- `templates/` : `index`, `front-page`, `page`, `single`, `archive`, `home`, `search`, `404`, `page-mentions-legales`, issus des PHP existants.
- `parts/` : `header`, `footer`, `blog-sidebar`. Leurs couleurs sont réglables dans l'Éditeur de site.
- **Menus :** bloc Navigation natif reprenant le menu principal existant (ID 5) ; le menu burger mobile est fourni par WordPress, la gestion dans `assets/js/theme.js` est supprimée.
- **Pied de page :** le comportement actuel (fond vert-jaune sur l'accueil, violet ailleurs) est reproduit par deux variantes de modèle ou de partie, sans PHP.

### Tailwind

Tailwind ne garde que la mise en page. Les couleurs viennent de `var(--wp--preset--color--<slug>)`, générées par WordPress depuis `theme.json`. Les variables `--color-*` de `input.css` sont supprimées ou deviennent des alias vers ces variables.

### Nettoyage

Supprimés : `inc/customizer.php` (les textes du Customizer ne sont lus nulle part ailleurs : code mort), `header.php`, `footer.php`, `front-page.php` et les autres modèles PHP remplacés, `wp_nav_menu`. `functions.php` est réduit à l'enregistrement des blocs, au support de l'éditeur et à la compatibilité CF7.

## Blocs maison et contenu existant

### Problème

Les 4 blocs `elb/section` de l'accueil portent leurs couleurs en hexadécimal figé (`titleBgColor`, `titleTextColor`, `contentTextColor`, par exemple `#3a2750`, `#cec440`, `#e1dda8`). Ils ne réagiraient pas à un changement de palette.

### Solution

- `elb/section` utilise les réglages de couleur natifs (`supports.color`) : fond, texte, et une couleur dédiée à la bande du titre. `elb/section-title` remplace sa variante claire/foncée par un choix de couleur de palette.
- **Compatibilité :** des `deprecated` dans `block.json` et `render.php` convertissent les anciens attributs hex vers le slug de palette correspondant, ou les gardent en couleur personnalisée s'ils ne correspondent à aucune couleur. Aucun message « bloc invalide ».
- **Migration du contenu :** un script WP-CLI ponctuel réécrit le contenu de la page d'accueil avec les nouveaux attributs, pour une base propre.
- **Éditeur fidèle :** styles de l'éditeur fournis par `theme.json` et `add_editor_style`, pour que l'éditeur corresponde au site publié.

### Interlignage et alinéa

L'interlignage est exposé par `theme.json`. L'alinéa (absent de Gutenberg) est fourni par un style de bloc « Alinéa » pour les paragraphes. Ces deux points répondent à l'email d'Elisabeth.

## Vérification

- **Comparaison visuelle :** le site restauré actuel (`localhost:8891`, thème classique) est la référence. Captures avant/après de l'accueil, du blog, d'un article, d'une archive, des mentions légales et de la 404, en bureau et en mobile. La conversion est validée si le rendu est identique.
- **Test d'édition :** changement du violet dans Styles, puis depuis le sélecteur d'un bloc ; tout ce qui doit suivre suit.
- **Non-régression du contenu :** après migration, l'accueil s'affiche et s'édite sans bloc invalide ; les ancres `#accueil`, `#contact` fonctionnent ; articles et logo s'affichent.
- **Contrôles techniques :** `pnpm build` passe ; pas d'erreur PHP avec `WP_DEBUG` ; le formulaire CF7 s'affiche encore (habillage final en partie 2).

## Livraison

Un `.zip` du thème, comme `themes/theme-elb-astroanalyses.zip` dans le dépôt. Pour tester, le wp-env séparé `~/elb-restore` (site restauré sur le port 8891, lancé avec `DOCKER_CONTEXT=default`) reste l'environnement de vérification.

## Risques

- **Droits d'Elisabeth :** l'Éditeur de site est sous Apparence. Elisabeth dit ne pas voir ce menu, alors que la sauvegarde montre deux comptes administrateurs (`destiny6470`, `ripcord4063`). Cause inconnue (autre compte, hébergeur, plugin de restriction). À clarifier avant le déploiement, sinon la conversion ne lui sert pas.
- **Fidélité visuelle :** la conversion de l'en-tête sticky, du menu mobile et du pied de page conditionnel (accueil/autres pages) est la zone la plus risquée ; elle est couverte par la comparaison visuelle.
- **Alias de variables :** si des classes Tailwind référencent encore `--color-*` après la migration, elles doivent pointer vers les variables WordPress ; à vérifier par recherche dans `src/` et `blocks/`.
