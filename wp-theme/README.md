# Thème ELB Astroanalyses

Thème WordPress basé sur le design Figma Astro. Palette olive (#999449) et violet (#3a2750), typographie Baskervville.

## Développement avec wp-env

Depuis le dossier **wp-site/** à la racine du dépôt :

```bash
cd wp-site
npm install
npm run start
```

Puis ouvrir http://localhost:8888 (identifiants par défaut : admin / password). Activer le thème « ELB Astroanalyses » et définir une page d’accueil statique (Réglages → Lecture).

Sans Docker :

```bash
npm run wp-env -- start --runtime=playground
```

## Contact Form 7

Le fichier `.wp-env.json` installe Contact Form 7. Après le premier démarrage :

1. Activer le plugin Contact Form 7.
2. Créer un formulaire dont l’ID est **1** (ou modifier le shortcode dans `front-page.php`).
3. Coller le contenu de `inc/cf7-contact-form-template.html` dans l’éditeur du formulaire.
4. Configurer l’onglet « Mail » (destinataire, sujet, etc.).

Le thème applique déjà les styles (champs #3c1d60, placeholders #9d984b).

## Menu

Dans Apparence → Menus, créer un menu et l’assigner à l’emplacement « Menu principal ». Liens suggérés : Accueil (#accueil), À propos (#approche), Consultation (#etude-du-theme), Contact (#contact), Blog (page des articles).

## Fichiers principaux

- `front-page.php` : page d’accueil (hero, approche, étude du thème, à propos, contact).
- `assets/css/main.css` : variables et styles (Figma).
- `template-parts/contact-form-fallback.php` : formulaire affiché si CF7 n’est pas actif.
