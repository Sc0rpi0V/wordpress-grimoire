# Développement de thèmes WordPress

## 2.1. Structure d’un thème

Un thème WordPress est composé de fichiers PHP, CSS, et parfois JavaScript. Ces fichiers définissent la structure, le style, et les fonctionnalités d'un site web. Voici les fichiers minimum requis pour qu’un thème fonctionne :

### Fichiers obligatoires :
- **`style.css`** :
  - Contient les métadonnées du thème (nom, auteur, version, etc.) et les styles CSS de base.
  - Exemple d'en-tête :
    ```css
    /*
    Theme Name: Mon Thème WordPress
    Author: Votre Nom
    Description: Un thème WordPress personnalisé.
    Version: 1.0
    */
    ```

- **`index.php`** :
  - Fichier principal qui agit comme un fallback si aucun autre template spécifique n'est disponible.

- **`functions.php`** :
  - Permet d’ajouter des fonctionnalités au thème, comme l’enregistrement de scripts et styles, ou l’activation de fonctionnalités natives de WordPress.

### Autres fichiers courants :
- **`header.php`**, **`footer.php`**, **`sidebar.php`** :
  - Fragments de structure réutilisables pour l'en-tête, le pied de page et les barres latérales.

- **`single.php`**, **`page.php`** :
  - Modèles respectivement pour les articles (posts) et les pages.

- **`archive.php`**, **`category.php`**, **`tag.php`** :
  - Modèles pour afficher les archives de contenus et les taxonomies (catégories, étiquettes).

- **`404.php`** :
  - Modèle pour les pages d'erreur (non trouvé).

---

## 2.2. Hiérarchie des templates

La hiérarchie des templates est une méthode organisée que WordPress utilise pour déterminer quel fichier de template charger en fonction de la requête de l’utilisateur.

### Exemple de hiérarchie :
- **Page d’un article unique** :
  1. `single-{post-type}.php` (exemple : `single-product.php` pour un custom post type "product").
  2. `single.php`
  3. `index.php`

- **Page d'une catégorie** :
  1. `category-{slug}.php` (exemple : `category-news.php`).
  2. `category-{ID}.php` (exemple : `category-12.php`).
  3. `category.php`
  4. `archive.php`
  5. `index.php`

- **Pages statiques** :
  1. `page-{slug}.php` (exemple : `page-contact.php`).
  2. `page-{ID}.php` (exemple : `page-42.php`).
  3. `page.php`
  4. `index.php`

WordPress suit cette logique pour chaque type de contenu, ce qui permet de personnaliser précisément chaque partie du site.

---

## 2.3. Personnalisation avec le fichier `functions.php`

Le fichier `functions.php` est un endroit central pour ajouter des fonctionnalités personnalisées à un thème. Il est chargé automatiquement par WordPress et peut inclure du PHP pur ou des fonctions natives WordPress.

### Ajouter des scripts et des styles :

Voici un exemple pour inclure des fichiers CSS et JS :
```php
function enqueue_scripts_styles() {
    // Ajouter une feuille de style
    wp_enqueue_style('main-style', get_stylesheet_uri());

    // Ajouter un fichier JavaScript
    wp_enqueue_script(
        'custom-js',
        get_template_directory_uri() . '/js/custom.js',
        array('jquery'), // Dépendance à jQuery
        null,           // Version (null pour utiliser celle par défaut)
        true            // Charger dans le footer
    );
}
add_action('wp_enqueue_scripts', 'enqueue_scripts_styles');
```

### Déclarer des supports de thème :

WordPress offre des fonctionnalités natives qui doivent être activées dans le fichier `functions.php`. Par exemple :

```php
// Activer le support du logo personnalisé
add_theme_support('custom-logo');

// Activer le support des images mises en avant
add_theme_support('post-thumbnails');

// Activer le support des menus
add_theme_support('menus');
```

### Enregistrer un emplacement de menu personnalisé :
```php
function register_custom_menus() {
    register_nav_menus(array(
        'header-menu' => __('Menu Principal'),
        'footer-menu' => __('Menu de Pied de Page')
    ));
}
add_action('init', 'register_custom_menus');
```