# Conversion en thème de blocs — Plan d'implémentation

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Convertir le thème `theme-elb-astroanalyses` en thème de blocs à l'identique visuel, pour que couleurs, typographie et interlignage se règlent par clic dans l'Éditeur de site.

**Architecture:** `theme.json` v3 devient la source des couleurs et polices ; `templates/` et `parts/` HTML remplacent les PHP ; Tailwind ne garde que la mise en page et lit `var(--wp--preset--color--*)`. Les zones complexes (grille de cartes du blog, barre latérale, article) restent rendues par des blocs dynamiques PHP qui réutilisent les `template-parts/` existants, pour garantir la fidélité. Les blocs `elb/section` et `elb/section-title` passent aux couleurs natives avec `deprecated` pour le contenu existant.

**Tech Stack:** WordPress 7.1 (blocs, `theme.json` v3), PHP 8.3, Tailwind CSS 4 (`pnpm build`), WP-CLI via `@wordpress/env`, Playwright (captures).

**Spec:** `docs/superpowers/specs/2026-11-11-block-theme-conversion-design.md`

## Global Constraints

- Conversion **à l'identique** : aucune modification visuelle (option A validée).
- Palette (slug → valeur) : `fond #999449`, `violet #3a2750`, `violet-formulaire #3c1d60`, `texte-fonce #320166`, `texte-clair #999449`, `champs #9d984b`, `citation #282828`, `pied-de-page #3a2750`, `blanc #ffffff`, `jaune-vif #cec440`, `jaune-pale #e1dda8`.
- Police Baskervville embarquée dans le thème (pas de Google Fonts). `contentSize` 1210px. `typography.lineHeight: true`.
- Textdomain `elb-astro`. Textes en français.
- Environnement de test : `~/elb-restore`, port 8891, toujours avec `export DOCKER_CONTEXT=default` ; commande WP-CLI : `npx @wordpress/env run cli wp …` depuis `~/elb-restore`. Le thème y est monté depuis le dépôt.
- Le dépôt contient des changements déjà indexés (`main.css`, `section.js`, `footer.php`, `input.css`, `render.php`) : chaque commit n'ajoute que ses propres fichiers (`git add <chemins>` explicites).
- Hors périmètre : formulaire CF7 (fond des champs, RGPD), domaine, documentation.

## Review Focus

- Pied de page sur l'accueil (fond vert-jaune, texte foncé) différent des autres pages (violet) : test visuel des deux.
- Page d'accueil restaurée contenant des `elb/section` à anciens attributs hex : aucun « bloc invalide » à l'ouverture dans l'éditeur.
- Ancres de menu `#accueil`, `#etude-du-theme`, `#a-propos`, `#contact` toujours fonctionnelles (le filtre `elb_astro_onepage_menu_url` disparaît avec `wp_nav_menu`).
- Page 2 du blog (`/page/2/`) : pas de carte « à la une » ; blog vide : message `content-none`.
- Menu mobile : ouverture/fermeture du burger sans `theme.js`.

---

### Task 0: Captures de référence (avant tout changement)

**Files:**
- Create: `tools/screenshots.mjs`

**Interfaces:**
- Produces: `node tools/screenshots.mjs <outDir>` → écrit `<outDir>/<page>-<desktop|mobile>.png` pour les pages `accueil`, `blog`, `article`, `archive`, `mentions`, `404` (chemins fixés au Step 1). Utilisé par la Task 8.

- [ ] **Step 1: Lister les URLs réelles** : `wp post list --post_type=page,post --fields=ID,post_name,post_status` et `wp rewrite structure` dans `~/elb-restore`. Reporter les chemins dans un tableau `PAGES` en tête du script (accueil, page des articles « Dernières publications », article « Historique », une archive de catégorie, mentions légales si publiée sinon la créer en brouillon exclu, `/introuvable/` pour la 404).
- [ ] **Step 2: Écrire `tools/screenshots.mjs`** (Playwright, chromium) : pour chaque page et pour les viewports 1440×900 et 390×844, `page.screenshot({ fullPage: true })` après `networkidle`, nom `<page>-<viewport>.png`.
- [ ] **Step 3: Installer Playwright hors dépôt** : `npx --yes playwright install chromium` (pas de dépendance ajoutée au `package.json`).
- [ ] **Step 4: Capturer la référence** : `BASE=http://localhost:8891 node tools/screenshots.mjs /tmp/claude-1000/-home-romain-elb-astroanalyses-fr-wp/6d1a55ab-2ce4-46ba-9f66-bfcee178b70a/scratchpad/shots/before` — Expected : 12 PNG, aucun vide.
- [ ] **Step 5: Commit**
```bash
git add tools/screenshots.mjs
git commit -m "Add screenshot tool for visual regression checks"
```

### Task 1: `theme.json`, police embarquée, variables Tailwind

**Files:**
- Create: `themes/theme-elb-astroanalyses/theme.json`
- Create: `themes/theme-elb-astroanalyses/assets/fonts/baskervville-*.woff2` (normal + italic)
- Modify: `themes/theme-elb-astroanalyses/src/input.css` (bloc `@layer theme`, lignes ~8-20)
- Modify: `themes/theme-elb-astroanalyses/functions.php` (retirer l'enqueue Google Fonts, lignes ~30-35)

**Interfaces:**
- Produces: variables `--wp--preset--color--<slug>` et `--wp--preset--font-family--baskervville`, utilisées par toutes les tâches suivantes ; les variables Tailwind `--color-*` deviennent des alias : `--color-violet: var(--wp--preset--color--violet)`, idem pour chaque slug de la palette (`--color-bg` → `fond`, `--color-text-dark` → `texte-fonce`, `--color-text-light` → `texte-clair`, `--color-placeholder` → `champs`, `--color-quote` → `citation`, `--color-footer-bg` → `pied-de-page`, `--color-white` → `blanc`, `--color-violet-form` → `violet-formulaire`).

- [ ] **Step 1: Télécharger les woff2 de Baskervville** (licence OFL) dans `assets/fonts/` via google-webfonts-helper ou le dépôt Google Fonts ; noter la licence dans `assets/fonts/LICENSE.txt`.
- [ ] **Step 2: Écrire `theme.json`** (`"version": 3`) : palette ci-dessus avec noms français (« Fond vert-jaune », « Violet », « Violet du formulaire », « Texte foncé », « Texte clair », « Fond des champs », « Citation », « Pied de page », « Blanc », « Jaune vif », « Jaune pâle ») ; `fontFamilies` avec `fontFace` pointant vers `file:./assets/fonts/…` ; `settings.typography.lineHeight: true`, `settings.layout.contentSize: "1210px"`, `wideSize: "1210px"` ; `styles` : fond `fond`, texte `texte-fonce`, police Baskervville, éléments `link` (violet, souligné au survol), `heading`, `button`, bloc `core/quote` (bordure gauche violet, texte `citation`, italique) — valeurs reprises de `input.css` lignes 30-200.
- [ ] **Step 3: Remplacer `@layer theme` de `input.css`** par les alias listés dans Interfaces (garder `--max-width`, `--header-height`, `--line-decor-height`, `--font-main: var(--wp--preset--font-family--baskervville)`).
- [ ] **Step 4: Retirer l'enqueue Google Fonts** de `functions.php`.
- [ ] **Step 5: Vérifier** : `pnpm build` passe ; `curl -s http://localhost:8891/ | grep -c "wp--preset--color--violet"` ≥ 1 ; la page d'accueil est visuellement inchangée (même thème classique encore actif pour les modèles).
- [ ] **Step 6: Commit**
```bash
git add themes/theme-elb-astroanalyses/theme.json themes/theme-elb-astroanalyses/assets/fonts themes/theme-elb-astroanalyses/src/input.css themes/theme-elb-astroanalyses/assets/css/main.css themes/theme-elb-astroanalyses/functions.php
git commit -m "Add theme.json palette, embedded font and Tailwind aliases"
```

### Task 2: Parties `header` et `footer`

**Files:**
- Create: `themes/theme-elb-astroanalyses/parts/header.html`, `parts/footer.html`, `parts/footer-home.html`
- Modify: `themes/theme-elb-astroanalyses/src/input.css` (styles `.site-header`, `.site-footer` si les classes Tailwind inline ne suffisent pas)

**Interfaces:**
- Produces: `parts/header.html`, `parts/footer.html` (violet, `pied-de-page`), `parts/footer-home.html` (fond `fond`, texte `texte-fonce`) ; référencés par `<!-- wp:template-part {"slug":"header","tagName":"header"} /-->` dans les modèles.

- [ ] **Step 1: `parts/header.html`** : groupe collant (`position:sticky; top:0; z-index:50; height:96px`) fond `violet`, contenant Logo du site (`core/site-logo`, `width` ~64), Titre du site (`core/site-title`, `level:0`, majuscules, couleur `fond`), bloc `core/navigation` (`overlayMenu:"mobile"`, couleur de texte `texte-clair`, `ref` = menu principal existant ID 5) — reproduire les classes de `header.php` lignes 18-66.
- [ ] **Step 2: `parts/footer.html`** : groupe fond `pied-de-page`, logo centré, ligne « © {année} … Tous droits réservés. | Mentions légales » (bloc `core/paragraph` avec lien `/mentions-legales/`), ligne « Fait par Romain AYME » (lien `https://romain-ay.me`). L'année vient d'un bloc `core/shortcode` ou d'un petit bloc dynamique `elb/copyright-year` si le shortcode n'existe pas ; choisir le shortcode `[elb_year]` enregistré dans `functions.php`.
- [ ] **Step 3: `parts/footer-home.html`** : copie de `footer.html` avec fond `fond` et texte `texte-fonce`.
- [ ] **Step 4: Vérifier** (après Task 3) que les 3 parties apparaissent dans Apparence → Éditeur → Modèles et parties.
- [ ] **Step 5: Commit**
```bash
git add themes/theme-elb-astroanalyses/parts themes/theme-elb-astroanalyses/functions.php themes/theme-elb-astroanalyses/src/input.css
git commit -m "Add header and footer template parts"
```

### Task 3: Modèles de contenu (accueil, page, mentions légales, index, 404, search)

**Files:**
- Create: `themes/theme-elb-astroanalyses/templates/index.html`, `front-page.html`, `page.html`, `page-mentions-legales.html`, `404.html`, `search.html`
- Modify: `themes/theme-elb-astroanalyses/theme.json` (clé `customTemplates` : `page-mentions-legales` « Mentions légales »)

**Interfaces:**
- Consumes: parts de la Task 2.
- Produces: `templates/index.html` — sa présence active le mode thème de blocs.

- [ ] **Step 1: `front-page.html`** : header, `core/group` (`tagName:"main"`, classe `front-page-main`, marge haute 12/16) contenant `core/post-content` (classe `front-page-content entry-content`), `footer-home`.
- [ ] **Step 2: `page.html`** : header, `main` avec article : `core/post-title` (classe `section-title section-title-dark`, niveau 1) + séparateur décoratif (classe `section-title-lines`) + `core/post-content` (`entry-content`), footer.
- [ ] **Step 3: `page-mentions-legales.html`** : comme `page.html`, titre variante claire, contenu dans un groupe fond `violet`, texte `texte-clair`, rayon 24px (reprend `page-mentions-legales.php`).
- [ ] **Step 4: `index.html`, `404.html`, `search.html`** : header, `main`, boucle `core/query` simple avec `core/post-title` et `core/post-excerpt` (index/search), message pour la 404, footer.
- [ ] **Step 5: Vérifier** : `curl -s -o /dev/null -w "%{http_code}" http://localhost:8891/` = 200 ; `/mentions-legales/` = 200 ; `/introuvable/` = 404 ; `wp theme list` montre le thème comme « block theme » (`wp eval 'var_dump(wp_is_block_theme());'` → `bool(true)`).
- [ ] **Step 6: Commit**
```bash
git add themes/theme-elb-astroanalyses/templates themes/theme-elb-astroanalyses/theme.json
git commit -m "Add block templates for front page, pages, index, 404 and search"
```

### Task 4: Blog en blocs dynamiques (liste, barre latérale, article)

**Files:**
- Create: `themes/theme-elb-astroanalyses/blocks/blog-list/block.json`, `render.php`
- Create: `themes/theme-elb-astroanalyses/blocks/blog-sidebar/block.json`, `render.php`
- Create: `themes/theme-elb-astroanalyses/blocks/single-article/block.json`, `render.php`
- Create: `themes/theme-elb-astroanalyses/templates/home.html`, `archive.html`, `single.html`
- Modify: `themes/theme-elb-astroanalyses/functions.php` (`elb_astro_register_blocks()` : enregistrer les 3 blocs via `register_block_type( ELB_ASTRO_DIR . '/blocks/<nom>' )`)

**Interfaces:**
- Produces: blocs `elb/blog-list` (rend la boucle principale : `<ul class="blog-card-grid">` + `get_template_part('template-parts/content','excerpt')` avec `set_query_var('elb_blog_card_featured', 0 === $i && ! is_paged())` + `the_posts_pagination(['mid_size'=>1])`, ou `template-parts/content-none` si aucun article), `elb/blog-sidebar` (inclut `template-parts/blog-sidebar.php`), `elb/single-article` (inclut `template-parts/content-single.php` puis `the_post_navigation()` avec les mêmes textes que `single.php`). Aucun attribut.

- [ ] **Step 1: Écrire les 3 `block.json`** (`apiVersion 3`, `render: "file:./render.php"`, pas de script éditeur) et les 3 `render.php` en déplaçant le code correspondant de `home.php`, `archive.php`, `single.php`.
- [ ] **Step 2: `templates/home.html`** : header, section (`max-w-(--max-width)`, padding 12/16) avec en-tête (titre « Blog » niveau 1 `section-title section-title-dark` + `section-title-lines` + paragraphe d'intro identique à `home.php`), `core/columns` ou `div.blog-layout` contenant `elb/blog-list` et `elb/blog-sidebar`, footer.
- [ ] **Step 3: `templates/archive.html`** : idem avec `core/query-title` (type archive) et `core/term-description`.
- [ ] **Step 4: `templates/single.html`** : header, `main` avec `elb/single-article`, footer.
- [ ] **Step 5: Vérifier** : `/historique/`, la page « Dernières publications » et une catégorie répondent 200 ; `curl -s <article> | grep -c "post-nav-card"` ≥ 1 ; `curl -s <page-blog> | grep -c "blog-card-grid"` = 1 ; `curl -s <page-blog>/page/2/` (s'il existe) ne contient pas la classe « featured ».
- [ ] **Step 6: Commit**
```bash
git add themes/theme-elb-astroanalyses/blocks themes/theme-elb-astroanalyses/templates themes/theme-elb-astroanalyses/functions.php
git commit -m "Render blog list, sidebar and single article through dynamic blocks"
```

### Task 5: Couleurs natives sur `elb/section` et `elb/section-title`

**Files:**
- Create: `themes/theme-elb-astroanalyses/blocks/section/block.json`
- Modify: `themes/theme-elb-astroanalyses/blocks/section/render.php`, `blocks/section-title/block.json`, `blocks/section-title/render.php`, `assets/js/blocks/section.js`, `assets/js/blocks/section-title.js`
- Modify: `themes/theme-elb-astroanalyses/functions.php` (enregistrement des blocs depuis `block.json`)

**Interfaces:**
- Produces: `elb/section` avec `supports.color: { background: true, text: true }` + attribut `titleBandColor` (slug de palette, string) ; `elb/section-title` avec `supports.color.text: true` ; une fonction `elb_astro_migrate_section_attrs( array $attrs ): array` (dans `inc/section-migration.php`) qui convertit `titleBgColor`/`titleTextColor`/`contentTextColor` hex en slugs de palette (`#3a2750`→`violet`, `#999449`→`fond`/`texte-clair`, `#cec440`→`jaune-vif`, `#e1dda8`→`jaune-pale`) ou conserve la valeur hex dans `style.color.*` si aucune correspondance. Consommée par les `deprecated` et par la Task 6.

- [ ] **Step 1: Test d'abord** — créer `tools/test-section-migration.php` (exécuté par `wp eval-file`) qui appelle `elb_astro_migrate_section_attrs()` et vérifie : `['titleBgColor'=>'#3a2750']` → `titleBandColor === 'violet'` ; `['contentTextColor'=>'#e1dda8']` → `textColor === 'jaune-pale'` ; `['titleTextColor'=>'#123456']` → conservé dans `style.color.text`.
- [ ] **Step 2: Run** `wp eval-file tools/test-section-migration.php` — Expected : échec (fonction absente).
- [ ] **Step 3: Implémenter `elb_astro_migrate_section_attrs`** dans `inc/section-migration.php` (carte hex→slug construite depuis `theme.json`, comparaison insensible à la casse).
- [ ] **Step 4: Run** le test — Expected : tous les assertions passent.
- [ ] **Step 5: Écrire `blocks/section/block.json`** (attributs `title`, `variant`, `lines`, `tagName`, `titleBandColor` ; `supports` : `anchor`, `align`, `color`, `html:false`) et adapter `render.php` pour lire fond/texte natifs (classes `has-<slug>-background-color`, `has-<slug>-color` générées par `get_block_wrapper_attributes`) et la bande du titre (`var(--wp--preset--color--<titleBandColor>)`), en gardant la structure HTML et les classes CSS actuelles.
- [ ] **Step 6: `deprecated`** : dans `section.js`/`section-title.js`, déclarer l'ancienne version (anciens attributs hex) avec `migrate: ( attrs ) => attrs converti` ; côté PHP, `render.php` appelle `elb_astro_migrate_section_attrs()` si un ancien attribut est présent (rendu correct même avant la réécriture en base).
- [ ] **Step 7: Contrôle éditeur** : ouvrir l'accueil restauré dans l'éditeur (Playwright : `/wp-admin/post.php?post=2&action=edit`) — aucune bannière « bloc invalide » ; les sélecteurs de couleur du bloc proposent la palette du site.
- [ ] **Step 8: Commit**
```bash
git add themes/theme-elb-astroanalyses/blocks themes/theme-elb-astroanalyses/inc/section-migration.php themes/theme-elb-astroanalyses/assets/js/blocks themes/theme-elb-astroanalyses/functions.php tools/test-section-migration.php
git commit -m "Use native color supports on section blocks with deprecation path"
```

### Task 6: Migration du contenu de l'accueil

**Files:**
- Create: `tools/migrate-front-page.php` (exécuté par `wp eval-file`)

**Interfaces:**
- Consumes: `elb_astro_migrate_section_attrs()` (Task 5).
- Produces: contenu de la page ID 2 réécrit ; idempotent (second passage : aucune modification).

- [ ] **Step 1: Écrire `tools/migrate-front-page.php`** : charger `get_post(2)`, `parse_blocks()`, pour chaque bloc `elb/section` remplacer les attributs via `elb_astro_migrate_section_attrs()`, `serialize_blocks()`, `wp_update_post()` ; afficher le nombre de blocs modifiés.
- [ ] **Step 2: Run (1er passage)** : `wp eval-file tools/migrate-front-page.php` — Expected : « 4 blocs migrés ».
- [ ] **Step 3: Run (2e passage)** — Expected : « 0 bloc migré ».
- [ ] **Step 4: Vérifier** : `wp post get 2 --field=post_content | grep -c 'titleBgColor'` = 0 ; ancres : `curl -s http://localhost:8891/ | grep -oE 'id="(etude-du-theme|a-propos|contact)"'` renvoie les 3 ancres.
- [ ] **Step 5: Commit**
```bash
git add tools/migrate-front-page.php
git commit -m "Add idempotent migration of front page section attributes"
```

### Task 7: Menu, ancres, style « Alinéa », nettoyage

**Files:**
- Modify: `themes/theme-elb-astroanalyses/functions.php`, `assets/js/theme.js`, `style.css`, `src/input.css`
- Create: `themes/theme-elb-astroanalyses/assets/js/block-styles.js` (ou `register_block_style` en PHP)
- Delete: `inc/customizer.php`, `header.php`, `footer.php`, `front-page.php`, `page.php`, `archive.php`, `home.php`, `single.php`, `index.php`, `page-mentions-legales.php`

**Interfaces:**
- Produces: style de bloc `core/paragraph` nommé `alinea` (étiquette « Alinéa », classe `is-style-alinea`, `text-indent: 1.5em`).

- [ ] **Step 1: Ancres du menu** : avec la Navigation native, les liens du menu 5 pointent vers des URLs `/#ancre` ; vérifier avec `wp menu item list 5` ; si certains pointent vers `/accueil` etc., les corriger via `wp menu item update` ; supprimer `elb_astro_onepage_menu_url` et `elb_astro_fallback_menu` de `functions.php`.
- [ ] **Step 2: Style « Alinéa »** : `register_block_style( 'core/paragraph', [ 'name' => 'alinea', 'label' => 'Alinéa' ] )` dans `functions.php` + règle `.is-style-alinea { text-indent: 1.5em; }` dans `input.css`.
- [ ] **Step 3: `theme.js`** : supprimer le code du burger ; si le fichier devient vide, le supprimer et retirer son enqueue.
- [ ] **Step 4: Supprimer** `inc/customizer.php` (et son `require_once`) et les modèles PHP listés.
- [ ] **Step 5: `style.css`** : laisser l'en-tête de thème tel quel (le domaine change en partie 3).
- [ ] **Step 6: Vérifier** : `pnpm build` passe ; `wp eval 'echo wp_is_block_theme() ? "ok" : "ko";'` → `ok` ; le journal PHP (`wp-content/debug.log` du conteneur) ne contient aucune erreur nouvelle ; `/` et `/historique/` renvoient 200.
- [ ] **Step 7: Commit**
```bash
git add -A themes/theme-elb-astroanalyses
git commit -m "Remove classic PHP templates and Customizer, add paragraph indent style"
```

### Task 8: Comparaison visuelle et test d'édition

**Files:** aucun fichier du thème (rapports dans le scratchpad).

**Interfaces:**
- Consumes: `tools/screenshots.mjs` (Task 0).

- [ ] **Step 1: Captures « après »** : `BASE=http://localhost:8891 node tools/screenshots.mjs <scratchpad>/shots/after`.
- [ ] **Step 2: Comparer** chaque paire avant/après (pixelmatch ou lecture visuelle des PNG avec Read) ; noter chaque écart (en-tête collant, menu mobile, pied de page accueil vs autres, cartes du blog, mentions légales, 404).
- [ ] **Step 3: Corriger** les écarts dans les parties/modèles/`input.css` et recommencer Steps 1-2 jusqu'à l'identité visuelle (écarts de rendu de police sous 1px tolérés).
- [ ] **Step 4: Test d'édition** (critère principal du spec) : via WP-CLI, modifier le style global `violet` (`wp eval` sur `WP_Theme_JSON_Resolver`/`wp_global_styles` du thème) à `#2a6f4f`, recapturer l'accueil : en-tête, bandes de titre, liens, boutons et pied de page doivent suivre ; puis restaurer la valeur d'origine.
- [ ] **Step 5: Test depuis le sélecteur d'un bloc** : dans l'éditeur (Playwright), ouvrir l'accueil, sélectionner un `elb/section`, vérifier que la palette du site est proposée dans Couleur → Fond ; ne rien enregistrer.
- [ ] **Step 6: Commit** des corrections éventuelles
```bash
git add themes/theme-elb-astroanalyses
git commit -m "Fix visual differences found in before/after comparison"
```

### Task 9: Livraison

**Files:**
- Modify: `themes/theme-elb-astroanalyses.zip` (artefact existant, non versionné)

- [ ] **Step 1: Build final** : `pnpm build`.
- [ ] **Step 2: Zip** : depuis `themes/`, `zip -r theme-elb-astroanalyses.zip theme-elb-astroanalyses -x "*/node_modules/*" "*/src/*"`.
- [ ] **Step 3: Test d'installation propre** : dans un second wp-env vierge (ou `wp theme install` du zip sur `~/elb-restore` après désactivation temporaire), activer le thème et vérifier `/` = 200 et `wp_is_block_theme()` = true.
- [ ] **Step 4: Rapport** : résumer à l'utilisateur les écarts visuels restants, le résultat des tests et rappeler le prérequis des droits d'accès d'Elisabeth (spec, « Risques »).

---

## Self-review

- **Couverture du spec :** `theme.json`/palette/police/interlignage (T1) ; modèles et parties (T2-T4) ; navigation et burger (T2, T7) ; pied de page conditionnel (T2-T3, vérifié T8) ; Tailwind aliasé (T1) ; nettoyage Customizer (T7) ; blocs natifs + `deprecated` + migration WP-CLI (T5-T6) ; alinéa (T7) ; interlignage (T1) ; comparaison visuelle, test d'édition, non-régression (T0, T6, T8) ; livraison zip (T9). Aucune lacune.
- **Cohérence des noms :** `elb_astro_migrate_section_attrs` (T5, consommée T6), slugs de palette identiques entre T1, T5 et les Global Constraints, `titleBandColor` défini en T5 seulement.
- **Écart assumé avec le spec :** la grille de cartes du blog, la barre latérale et l'article sont rendus par des blocs dynamiques PHP (T4) plutôt que réécrits en blocs natifs, pour garantir l'identité visuelle ; leurs couleurs restent pilotées par la palette via les alias Tailwind.
