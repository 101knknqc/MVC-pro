# Installer CinéGo en local (WAMP)

## 1. Récupérer le code
Télécharge la branche `cinego-foundation` : https://github.com/Thibaut-htz/cin-go/archive/refs/heads/cinego-foundation.zip

Extrais le contenu dans `C:\\wamp64\\www\\cin-go`.

## 2. Configuration MySQL
La base `cinego` existe déjà si tu as suivi les premières étapes. Vérifie qu'elle utilise `utf8mb4_unicode_ci`.

Si tu as déjà installé CinéGo, exécute **dans l'ordre et une seule fois** `database/migrations/003_heiwastream_tmdb.sql`, puis `database/migrations/004_heiwa_catalogue_import.sql` dans phpMyAdmin. La migration 003 ajoute l'identifiant TMDB du lecteur; la 004 ajoute les métadonnées HeiwaStream et la mémorisation des ETags d'export.

Pour une nouvelle installation, importe `database/cinego.sql` à jour : la colonne `tmdb_id` est déjà incluse.

## 3. Configuration PHP
À la racine du projet, crée `config.local.php` (ce fichier n'est pas envoyé sur GitHub) :

```php
<?php
$CINEGO_DB_HOST = '127.0.0.1';
$CINEGO_DB_NAME = 'cinego';
$CINEGO_DB_USER = 'root';
$CINEGO_DB_PASS = '';
$CINEGO_HEIWA_SITE_ID = 'pk_16Jed67W5etRWndH';
// La clé secrète hs_... n'est pas nécessaire pour afficher le lecteur iframe.
// Si tu utilises plus tard les routes API serveur, conserve-la uniquement ici.
$CINEGO_HEIWA_API_KEY = 'COLLE_TA_CLE_HS_ICI';
```

Adapte le nom d'utilisateur et le mot de passe MySQL si nécessaire.

### Importer le catalogue HeiwaStream
Dans `config.local.php`, colle ta vraie clé API `hs_...` dans `$CINEGO_HEIWA_API_KEY`. Ne la mets jamais dans GitHub, dans une vue PHP ou dans du JavaScript. L'identifiant public `pk_...` sert uniquement à construire l'iframe du lecteur.

Active l'extension PHP cURL dans WAMP. Connecte-toi ensuite avec un compte administrateur, ouvre `/fr/Admin/titles` et utilise le bouton **Importer / synchroniser le catalogue**. CinéGo appelle côté serveur `/export/titles` et `/export/episodes`, enregistre les identifiants TMDB, les affiches et les métadonnées, puis rattache les épisodes à leurs séries. Les ETags sont conservés en base pour éviter de re-télécharger les exports inchangés. HeiwaStream limite les exports à 10 par heure par compte; évite de lancer des imports répétés inutilement.

## 4. Créer le premier administrateur
Crée d'abord un compte normal depuis `http://localhost/cin-go/fr/Auth/register`.
Dans phpMyAdmin, sélectionne la base `cinego`, onglet SQL, puis exécute en remplaçant l'adresse par celle de ton compte :

```sql
UPDATE users SET role = 'admin' WHERE email = 'ton-adresse@example.com';
```

Déconnecte-toi puis reconnecte-toi. Le lien **Administration** apparaîtra dans la navigation.

## 5. Accès
- Site : http://localhost/cin-go/fr/
- Catalogue : http://localhost/cin-go/fr/Catalogue
- Espace membre : http://localhost/cin-go/fr/Account
- Administration : http://localhost/cin-go/fr/Admin

## Notes
- Les affiches et arrière-plans sont des URL que tu ajoutes dans l'administration. Le téléversement local d'images sera une étape distincte.
- Pour les titres ajoutés manuellement, renseigne leur identifiant TMDB. Les titres importés récupèrent automatiquement leur identifiant et leurs saisons/épisodes.
- L'identifiant `pk_...` est public et sert au lecteur. La clé secrète `hs_...` ne doit jamais être placée dans le HTML, les vues PHP ou GitHub; le lecteur intégré par iframe n'en a pas besoin.
- Aucun appel à l'API TMDB n'est effectué : seul l'identifiant numérique est utilisé.
- Avant un déploiement public, configure un utilisateur MySQL dédié avec privilèges minimaux, HTTPS, sauvegardes et une politique de confidentialité. Les comptes membres ne doivent jamais avoir accès aux pages d'administration.
