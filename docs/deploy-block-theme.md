# Déploiement du thème bloc (production)

## Avant le jour J (go / no-go)
- **Droits d'Elisabeth** : le menu Apparence doit être visible pour elle (rôle `administrator`). Cause des menus manquants inconnue : à vérifier avec elle. Sans cela, ne pas déployer.
- **Menu classique** : il doit être assigné à l'emplacement `primary` en production (`wp menu location list` ; sinon l'assigner depuis un compte admin, Apparence → Menus). Sinon `migrate-navigation.php` s'arrête avec « Aucun menu à l'emplacement 'primary' ».
- **Sauvegarde** complète (base + fichiers) avec Backup Guard / rempart-backup, et téléchargement du zip du thème actuellement en ligne (le conserver hors serveur, par ex. à côté de la sauvegarde) : c'est le point de retour.
- Téléverser `tools/migrate-navigation.php` et `tools/migrate-front-page.php` hors du dossier du thème (ils ne sont PAS dans le zip), par ex. dans `~/tools/`.

## Fenêtre dégradée
Entre le remplacement du thème (même slug) et la fin des deux scripts, le menu du header et les anciens attributs hexadécimaux des sections sont dans un état intermédiaire. Choisir un créneau à faible trafic ou activer un plugin de maintenance, enchaîner remplacement + deux scripts sans pause, et ne contrôler le site public qu'ensuite.

## Ordre des opérations
1. **Installer** `themes/theme-elb-astroanalyses.zip` : Apparence → Thèmes → Ajouter → Téléverser, puis « Remplacer l'actuel par le téléversé » (ou remplacement du dossier par SFTP).
2. **Activer** le thème si besoin (déjà actif en cas de remplacement).
3. **Menu** : depuis la racine WP, `wp eval-file ~/tools/migrate-navigation.php` (ajouter `--path=<racine WP>` si lancé d'ailleurs). Crée/met à jour le wp_navigation « Menu principal ».
4. **Accueil et sections** : `wp eval-file ~/tools/migrate-front-page.php --user=<admin>` (`--user` obligatoire : sans utilisateur admin, kses filtre les attributs des blocs). Sorties exactes : `Post N (type) : K bloc(s) migré(s)` par contenu, `Post N (type) : 0 bloc migré` si rien à faire, `Warning: Post N : échec (...)` en cas d'erreur, puis `Success: N blocs migrés`. Comparer à l'attendu ; **0 au total en production, ou tout « échec », = à investiguer**. Il se rabat sur la page de slug `accueil` si `page_on_front` est vide. Le contenu de production peut différer de la restauration locale.
5. **Supprimer** les scripts téléversés (`~/tools/`).
6. **Vérifier** la page Accueil dans l'éditeur (aucun bloc invalide ni « tentative de récupération »), le public (`/`, une page, blog, article, 404), puis Apparence → Éditeur → Styles et la liste des modèles.
7. **Purger les caches** : plugin de cache, CDN, navigateur (Ctrl+F5). La version du thème passe à 2.0.0, ce qui renomme les URL des CSS/JS.

À retenir : ne jamais pousser la base de la restauration locale en production (elle contient le vrai identifiant admin avec un mot de passe de test). Après toute mise à jour majeure de WordPress, re-tester le burger à 600 / 700 / 767 / 768 px (surcharge CSS de la navigation).

## Rollback
L'étape 4 réécrit tous les articles/pages contenant `elb/section` (pas seulement Accueil) avec des attributs par slug que l'ANCIEN thème ne sait pas lire. Il faut donc **restaurer la sauvegarde de la base** (obligatoire), puis réinstaller le zip précédent. Cela supprime aussi toute modification faite après la sauvegarde. Contrôler ensuite que `/` répond 200.

## Sans WP-CLI (décision pour l'utilisateur)
Hébergement OVH Starter : SSH/WP-CLI peut-être absents. Alternative : mu-plugin temporaire ou Code Snippets / WP Crontrol. C'est à l'utilisateur de décider ; aucun shim `WP_CLI::` n'a été écrit (les scripts l'appellent).
