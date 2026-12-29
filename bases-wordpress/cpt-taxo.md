# 10. Custom Post Types (CPT) et Custom Taxonomies

Les Custom Post Types et Custom Taxonomies permettent d'étendre WordPress pour gérer des types de contenus personnalisés (exemple : portfolio, produits, événements).

## 10.1. Création d'un Custom Post Type (CPT)

Voici un exemple complet pour créer un CPT nommé "Portfolio" :

```php
function creer_custom_post_type_portfolio() {
    // Configuration des libellés
    $labels = array(
        'name'              => 'Portfolios',
        'singular_name'     => 'Portfolio',
        'menu_name'         => 'Portfolios',
        'name_admin_bar'    => 'Portfolio',
        'add_new'          => 'Ajouter un Portfolio',
        'add_new_item'     => 'Ajouter un nouveau Portfolio',
        'edit_item'        => 'Modifier le Portfolio',
        'view_item'        => 'Voir le Portfolio',
    );

    // Configuration des arguments
    $args = array(
        'labels'        => $labels,
        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-portfolio', // Icône personnalisée dans le menu admin
        'supports'      => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt'
        ),
        'rewrite'       => array('slug' => 'portfolios'),
        'show_in_rest'  => true, // Permet l'utilisation dans Gutenberg
    );

    register_post_type('portfolio', $args);
}

add_action('init', 'creer_custom_post_type_portfolio');
```

### Points importants pour les CPT

1. **Paramètres essentiels**
   - `show_in_rest` : Activation du support Gutenberg
   - `supports` : Fonctionnalités WordPress activées
   - `rewrite` : Configuration des URL personnalisées
   - `public` : Visibilité publique du CPT

2. **Fonctionnalités supportées**
   - `title` : Titre du post
   - `editor` : Éditeur de contenu
   - `thumbnail` : Image mise en avant
   - `excerpt` : Extrait
   - `custom-fields` : Champs personnalisés
   - `revisions` : Système de révisions

## 10.2. Création de taxonomies personnalisées

Exemple de création d'une taxonomie "Types de projets" pour le CPT "Portfolio" :

```php
function creer_taxonomie_type_projet() {
    // Configuration des libellés
    $labels = array(
        'name'              => 'Types de projets',
        'singular_name'     => 'Type de projet',
        'search_items'      => 'Rechercher des types de projets',
        'all_items'         => 'Tous les types de projets',
        'edit_item'         => 'Modifier le type de projet',
        'update_item'       => 'Mettre à jour le type de projet',
        'add_new_item'      => 'Ajouter un nouveau type de projet',
    );

    // Configuration des arguments
    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true, // Fonctionne comme les catégories
        'show_in_rest'      => true, // Permet l'utilisation avec Gutenberg
        'rewrite'           => array('slug' => 'types-projets'),
    );

    register_taxonomy('type_projet', 'portfolio', $args);
}

add_action('init', 'creer_taxonomie_type_projet');
```

### Types de taxonomies

1. **Taxonomies hiérarchiques**
   - Similaires aux catégories
   - Permettent une structure parent/enfant
   - Exemple : Catégories de produits

2. **Taxonomies non-hiérarchiques**
   - Similaires aux étiquettes (tags)
   - Structure plate sans hiérarchie
   - Exemple : Tags de blog

### Bonnes pratiques

1. **Nommage**
   - Utiliser des noms clairs et descriptifs
   - Éviter les caractères spéciaux
   - Préfixer les fonctions

2. **Performance**
   - Limiter le nombre de taxonomies
   - Optimiser les requêtes
   - Utiliser la mise en cache

3. **Sécurité**
   - Valider les données
   - Échapper les sorties
   - Vérifier les permissions

### Utilisation dans les thèmes

```php
// Exemple de requête pour afficher les posts d'un CPT
$args = array(
    'post_type' => 'portfolio',
    'posts_per_page' => 10,
    'tax_query' => array(
        array(
            'taxonomy' => 'type_projet',
            'field'    => 'slug',
            'terms'    => 'web-design'
        )
    )
);

$query = new WP_Query($args);
```