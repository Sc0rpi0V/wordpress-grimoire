# Variables Globales Spécifiques à WordPress

Les variables globales sont utilisées dans le code de WordPress pour stocker des informations essentielles sur l'état de l'application, la configuration, les objets en cours, et plus encore. Il est recommandé d'utiliser les fonctions de l'API appropriées au lieu de modifier directement ces variables.

## Variables à l'intérieur de la boucle

Ces variables sont définies pendant que WordPress traite chaque article ou objet dans la boucle (Loop).

- **$post (WP_Post)**  
  L'objet de l'article courant. Contient toutes les informations relatives à l'article actuellement traité.

- **$posts**  
  Utilisé par certaines fonctions principales, à ne pas confondre avec `$query->$posts`, qui est une instance d'objet dans une requête personnalisée.

- **$authordata (WP_User)**  
  L'objet utilisateur de l'auteur de l'article actuel, contenant des informations sur l'auteur.

- **$currentday (string)**  
  Le jour où l'article a été publié.

- **$currentmonth (string)**  
  Le mois où l'article a été publié.

- **$page (int)**  
  Le numéro de page de l'article actuel. Utilisé lorsque l'article est paginé (via la variable de requête `page`).

- **$pages (array)**  
  Le contenu des pages d'un article. Chaque élément contient une partie du contenu séparée par le tag `<!--nextpage-->`.

- **$multipage (boolean)**  
  Indicateur pour savoir si l'article a plusieurs pages. Retourne `true` si l'article est paginé.

- **$more (boolean)**  
  Indicateur pour savoir si WordPress doit forcer l'application du tag `<!--more-->` pour l'article actuel.

- **$numpages (int)**  
  Le nombre total de pages dans l'article, lié à la variable `$pages`.

## Détection du navigateur

Ces variables stockent des données sur le navigateur de l'utilisateur.

- **$is_iphone (boolean)**  
  Indique si l'utilisateur utilise Safari sur iPhone.

- **$is_chrome (boolean)**  
  Indique si l'utilisateur utilise Google Chrome.

- **$is_safari (boolean)**  
  Indique si l'utilisateur utilise Safari.

- **$is_NS4 (boolean)**  
  Indique si l'utilisateur utilise Netscape 4.

- **$is_opera (boolean)**  
  Indique si l'utilisateur utilise le navigateur Opera.

- **$is_macIE (boolean)**  
  Indique si l'utilisateur utilise Internet Explorer sur Mac.

- **$is_winIE (boolean)**  
  Indique si l'utilisateur utilise Internet Explorer sur Windows.

- **$is_gecko (boolean)**  
  Indique si l'utilisateur utilise Firefox (basé sur le moteur Gecko).

- **$is_lynx (boolean)**  
  Indique si l'utilisateur utilise Lynx (un navigateur en ligne de commande).

- **$is_IE (boolean)**  
  Indique si l'utilisateur utilise Internet Explorer.

- **$is_edge (boolean)**  
  Indique si l'utilisateur utilise Microsoft Edge.

## Détection du serveur Web

Ces variables stockent des informations sur le serveur web sur lequel WordPress est exécuté.

- **$is_apache (boolean)**  
  Indique si le serveur utilise Apache HTTP Server.

- **$is_IIS (boolean)**  
  Indique si le serveur utilise Microsoft Internet Information Services (IIS).

- **$is_iis7 (boolean)**  
  Indique si le serveur utilise Microsoft IIS version 7.x.

- **$is_nginx (boolean)**  
  Indique si le serveur utilise Nginx.

## Variables de version

Ces variables stockent les informations sur les versions de WordPress, de la base de données, et d'autres outils.

- **$wp_version (string)**  
  La version installée de WordPress.

- **$wp_db_version (int)**  
  Le numéro de version de la base de données.

- **$tinymce_version (string)**  
  La version installée de l'éditeur TinyMCE.

- **$manifest_version (string)**  
  La version du manifeste du cache.

- **$required_php_version (string)**  
  La version de PHP requise pour l'installation actuelle de WordPress.

- **$required_mysql_version (string)**  
  La version de MySQL requise pour l'installation actuelle de WordPress.

## Variables diverses

Ces variables contiennent des informations diverses utilisées tout au long de WordPress.

- **$super_admins (array)**  
  Un tableau des identifiants des utilisateurs ayant des privilèges de super administrateur (utilisé dans les installations multisites).

- **$wp_query (object)**  
  L'instance globale de la classe WP_Query. Cette instance gère la requête principale de WordPress.

- **$wp_rewrite (object)**  
  L'instance globale de la classe WP_Rewrite, qui gère les règles de réécriture des URL.

- **$wp (object)**  
  L'instance globale de la classe WP qui gère l'environnement de WordPress.

- **$wpdb (object)**  
  L'instance globale de la classe wpdb. C'est l'objet qui permet d'interagir avec la base de données WordPress.

- **$wp_locale (object)**  
  L'instance globale de la classe WP_Locale, qui gère les paramètres locaux de l'installation.

- **$wp_admin_bar (object)**  
  L'instance globale de la classe WP_Admin_Bar. Cette instance gère l'affichage de la barre d'administration WordPress.

- **$wp_roles (object)**  
  L'instance globale de la classe WP_Roles, qui gère les rôles d'utilisateur dans WordPress.

- **$wp_meta_boxes (array)**  
  Un objet contenant toutes les metaboxes enregistrées, y compris leurs identifiants, arguments, fonctions de rappel et titres pour tous les types de contenu, y compris les types personnalisés.

- **$wp_registered_sidebars (array)**  
  Un tableau des sidebars enregistrées dans WordPress.

- **$wp_registered_widgets (array)**  
  Un tableau des widgets enregistrés dans WordPress.

- **$wp_registered_widget_controls (array)**  
  Un tableau des contrôles de widgets enregistrés dans WordPress.

- **$wp_registered_widget_updates (array)**  
  Un tableau des mises à jour des widgets enregistrés dans WordPress.

## Variables d'administration

Ces variables sont utilisées spécifiquement dans le tableau de bord d'administration de WordPress.

- **$pagenow (string)**  
  La page actuelle dans l'interface d'administration. Utilisé dans `wp-admin`.

- **$post_type (string)**  
  Le type de contenu utilisé dans l'interface d'administration (par exemple, "post", "page" ou un type personnalisé).

- **$allowedposttags (array)**  
  Liste des balises HTML autorisées dans les contenus des posts.

- **$allowedtags (array)**  
  Liste des balises HTML autorisées dans le HTML global (utilisé dans les options, commentaires, etc.).

- **$menu (array)**  
  Tableau représentant le menu d'administration de WordPress.
