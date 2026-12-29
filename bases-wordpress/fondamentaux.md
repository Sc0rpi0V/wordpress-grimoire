# Fondamentaux de WordPress

## 1.1. Qu'est-ce que WordPress ?

- **CMS (Content Management System)** :  
  WordPress est un système de gestion de contenu open-source, créé pour faciliter la création et la gestion de sites web sans nécessiter de compétences avancées en programmation. Il est cependant hautement extensible et personnalisable, ce qui le rend idéal pour les développeurs.
  
- **Langage principal : PHP**  
  Le cœur de WordPress est écrit en PHP, mais il utilise également d'autres technologies :
  - **HTML** pour le balisage structurel.
  - **CSS** pour la mise en page et le design.
  - **JavaScript** (et notamment React via Gutenberg) pour les interactions dynamiques.
  - **MySQL** ou **MariaDB** pour la gestion de la base de données.

- **Popularité** :  
  WordPress alimente plus de 40% des sites web dans le monde, en raison de sa flexibilité, sa communauté active, et son écosystème riche en thèmes et extensions.

---

## 1.2. Structure de fichiers et répertoires

L'installation de WordPress comprend plusieurs répertoires et fichiers essentiels. Voici les principaux :

### Répertoires importants :
- `/wp-admin` :  
  Contient les fichiers liés à l'administration du site (tableau de bord, gestion des utilisateurs, réglages, etc.).
  
- `/wp-includes` :  
  Comprend les fichiers essentiels au fonctionnement interne de WordPress (fonctions principales, API, classes, etc.).

- `/wp-content` :  
  C'est ici que sont stockés les fichiers personnalisés :
  - **`/themes`** : Dossiers des thèmes actifs ou installés.  
  - **`/plugins`** : Répertoire pour les extensions installées.  
  - **`/uploads`** : Contient les fichiers téléchargés (images, vidéos, documents, etc.).

### Fichiers importants :
- `wp-config.php` :  
  Fichier principal de configuration. Contient :
  - Les informations de connexion à la base de données.
  - Les clés de sécurité.
  - D'autres réglages globaux (débogage, préfixe des tables, etc.).

- `.htaccess` :  
  Utilisé pour la gestion des permaliens et d'autres règles serveur (redirections, restrictions d'accès).

---

## 1.3. Base de données

WordPress repose sur une base de données relationnelle MySQL (ou MariaDB), où toutes les données du site sont stockées. La base de données contient des **tables principales** qu’il est crucial de connaître en tant que développeur :

### Tables principales :
- **`wp_posts`** :  
  Contient tous les contenus du site, y compris :
  - Articles (posts)
  - Pages
  - Révisions
  - Types de contenus personnalisés (custom post types)

- **`wp_postmeta`** :  
  Stocke les métadonnées associées aux contenus (par ex., champs personnalisés).

- **`wp_options`** :  
  Table où sont stockées les options globales du site (paramètres, options des extensions, etc.).

- **`wp_users`** et **`wp_usermeta`** :  
  Ces tables gèrent les utilisateurs et leurs métadonnées (rôles, permissions, préférences, etc.).

- **`wp_terms`**, **`wp_term_taxonomy`** et **`wp_term_relationships`** :  
  Ces tables gèrent les taxonomies (catégories, étiquettes et taxonomies personnalisées) et leurs relations.

---

## 1.4. Hooks : Actions et Filtres

Les hooks sont l'un des concepts clés pour les développeurs WordPress. Ils permettent d’interagir avec le cœur de WordPress sans modifier directement ses fichiers, ce qui garantit des mises à jour sans conflit.

### Types de Hooks :
1. **Actions** :  
   Permettent d’ajouter du code à un moment précis.  
   Exemple :
  ```php
    function ma_fonction_personnalisee() {
        // Code à exécuter
    }
    add_action('init', 'ma_fonction_personnalisee');
  ```

2. **Filtres** : 
  Permettent de modifier des données avant qu'elles ne soient utilisées ou affichées.
  Exemple :
  ```php
  function modifier_contenu($contenu) {
      return $contenu . '<p>Texte ajouté après le contenu.</p>';
  }
  add_filter('the_content', 'modifier_contenu');
  ```

###  Meilleures pratiques avec les Hooks :

Préfixez vos fonctions pour éviter les conflits avec d’autres plugins ou thèmes.
Utilisez des priorités pour gérer l’ordre d’exécution des hooks (le second paramètre d'add_action ou add_filter).
Documentez vos hooks pour faciliter la maintenance.