# wp-site — Environnement WordPress

Ce dossier regroupe le projet WordPress (thème + wp-env) pour ELB Astroanalyses.

## Contenu

- **wp-theme/** — Thème WordPress « ELB Astroanalyses » (design Figma Astro)
- **.wp-env.json** — Configuration wp-env (thème mappé, Contact Form 7 installé)
- **package.json** — Scripts pour lancer l’environnement local

## Démarrage

```bash
npm install
npm run start
```

Puis ouvrir http://localhost:8888 (admin / password). Activer le thème et configurer la page d’accueil.

## Contenu mock (wp-env + WP-CLI)

Une fois l'environnement démarré (`npm run start`), tu peux générer du contenu de test avec WP-CLI via wp-env :

```bash
# 15 articles (posts)
npm run seed:posts

# 5 pages
npm run seed:pages

# Les deux
npm run seed
```

Les posts/pages sont créés avec du titre et contenu factices (lorem ipsum). Pour du contenu plus riche :

```bash
npm run wp-env run cli -- wp post generate --count=10 --post_content
```

Voir **wp-theme/README.md** pour la configuration du thème (menu, Contact Form 7, etc.).
