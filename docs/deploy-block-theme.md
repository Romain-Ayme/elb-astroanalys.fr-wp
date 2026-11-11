# Déploiement du thème bloc (production)

Prérequis : accès administrateur WordPress. Le menu Apparence doit être visible (rôle `administrator`). La cause des menus manquants chez Elisabeth est inconnue : à vérifier avec elle avant la mise en ligne.

1. **Sauvegarde** : lancer une sauvegarde complète (base + fichiers) avec Backup Guard / rempart-backup. Télécharger aussi le zip du thème actuellement en ligne (rollback).
2. **Installer** `themes/theme-elb-astroanalyses.zip` : Apparence → Thèmes → Ajouter → Téléverser. Le slug étant identique, WordPress propose « Remplacer l'actuel par le téléversé » ; sinon remplacer le dossier par SFTP.
3. **Activer** le thème si nécessaire (il l'est déjà en cas de remplacement).
4. **Menu** : `wp eval-file tools/migrate-navigation.php` (crée/met à jour le wp_navigation « Menu principal » depuis le menu classique `primary` ; s'arrête avec un message clair s'il n'y en a pas).
5. **Accueil** : `wp eval-file tools/migrate-front-page.php --user=<admin>` (`--user` obligatoire : sans utilisateur admin, kses filtre les attributs des blocs à l'enregistrement).
6. **Vérifier** la page Accueil dans l'éditeur (aucun bloc invalide, aucune « tentative de récupération ») et le rendu public (`/`, une page, le blog, un article, 404).
7. **Vérifier** Apparence → Éditeur → Styles et la liste des modèles.

## Rollback
Restaurer la sauvegarde de la base, puis réinstaller le zip précédent du thème (étape 1).

## Sans WP-CLI (à décider)
L'hébergement (OVH Starter) n'a peut-être ni SSH ni WP-CLI. Dans ce cas, exécuter les deux scripts via un mu-plugin temporaire (qui `require` le script puis se supprime) ou via le plugin Code Snippets / WP Crontrol. Les scripts appellent `WP_CLI::` : un shim minimal serait à prévoir. Option non validée.
