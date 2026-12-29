# Documentation pour la création d'un Custom Post Type (CPT) en POO

Cette documentation explique comment créer un Custom Post Type (CPT) dans WordPress en utilisant la programmation orientée objet (POO), ainsi que la gestion de la réécriture des URL de ce CPT.

-----

## Partie 1 : Création du Custom Post Type

La création du CPT est encapsulée dans une classe. Cela permet d’organiser proprement le code et de limiter l’impact global sur l’environnement WordPress.

### Exemple de code pour le CPT

```php
 
<?php

class Name_CPT {

`    `// Définition de la constante pour le type de contenu personnalisé

`    `const POST_TYPE = 'name-domain';

`    `public function __construct() {
`        `// Hook pour enregistrer le Custom Post Type
`        `add_action('init', [$this, 'register_cpt']);
`    `}

`    `\**
`     `* Méthode pour enregistrer le Custom Post Type.
`     `*/

`    `public function register_cpt() {

`        `$labels = [
`            `'name' => __('Cpts', 'name-domain'),
`            `'singular_name' => __('Cpt', 'name-domain'),
`            `'add_new' => __('Add New Cpt', 'name-domain'),
`            `'add_new_item' => __('Add New Cpt', 'name-domain'),
`            `'edit_item' => __('Edit Cpt', 'name-domain'),
`            `'new_item' => __('New Cpt', 'name-domain'),
`            `'view_item' => __('View Cpt', 'name-domain'),
`            `'view_items' => __('View Cpts', 'name-domain'),
`            `'search_items' => __('Search Cpts', 'name-domain'),
`            `'not_found' => __('No cpts found', 'name-domain'),
`            `'not_found_in_trash' => __('No cpts found in trash', 'name-domain'),
`            `'all_items' => __('All Cpts', 'name-domain'),
`            `'archives' => __('Cpt Archives', 'name-domain'),
`            `'attributes' => __('Cpt Attributes', 'name-domain'),
`            `'insert_into_item' => __('Insert into cpt', 'name-domain'),
`            `'uploaded_to_this_item' => __('Uploaded to this cpt', 'name-domain'),
`            `'filter_items_list' => __('Filter cpts list', 'name-domain'),
`            `'items_list_navigation' => __('Cpts list navigation', 'name-domain'),
`            `'items_list' => __('Cpts list', 'name-domain'),
`            `'item_published' => __('Cpt published', 'name-domain'),
`            `'item_published_privately' => __('Cpt published privately', 'name-domain'),
`            `'item_reverted_to_draft' => __('Cpt reverted to draft', 'name-domain'),
`            `'item_scheduled' => __('Cpt scheduled', 'name-domain'),
`            `'item_updated' => __('Cpt updated', 'name-domain'),
`            `'item_link' => __('Cpt Link', 'name-domain'),
`            `'item_link_description' => __('A link to a cpt', 'name-domain'),
`        `];

`        `register_post_type(self::POST_TYPE, [
`            `'labels' => $labels,
`            `'public' => true,
`            `'has_archive' => false,
`            `'supports' => ['title', 'editor', 'excerpt', 'thumbnail'],
`            `'show_in_rest' => true,
`            `'menu_icon' => 'dashicons-format-quote',
`        `]);

`    `}

}
```

### Étapes principales :

1. **Déclaration d'une constante :**

   1. La constante POST_TYPE contient le slug du CPT, ici name-domain.
   1. Accessible uniquement via Cpt_CPT::POST_TYPE.

1. **Constructeur :**

   1. Le constructeur utilise add_action pour appeler la méthode register_cpt au moment approprié.

1. **Méthode register_cpt :**

   1. Définit les étiquettes (à l’aide d'un tableau associatif).
   1. Enregistre le CPT via register_post_type.

1. **Encapsulation :**

   1. Le code est encapsulé dans une classe pour éviter les conflits globaux.

-----

## Partie 2 : Gestion de la réécriture des URLs

Les règles de réécriture des URLs sont gérées via un filtre appliqué au moment de la déclaration du CPT.

### Exemple de code pour la réécriture

```php 

<?php

class Cpt_Rewrite {

`    `const POST_TYPE = 'name-domain';
`    `const SLUG = 'temoignages-distributeurs';

`    `public function __construct() {
`        `// Hook pour personnaliser les arguments du CPT
`        `add_filter('register_post_type_args', [$this, 'custom_rewrite_rules'], 10, 2);
`    `}

`    `\**
`     `* Modification des règles de réécriture du CPT.
`     `*
`     `* @param array $args Arguments du CPT.
`     `* @param string $post_type Le type de post en cours denregistrement.
`     `* @return array Arguments modifiés.
`     `*/

`    `public function custom_rewrite_rules($args, $post_type) {

`        `if ($post_type === self::POST_TYPE) {
`            `$args['rewrite'] = [
`                `'slug' => self::SLUG,
`                `'with_front' => false,
`            `];
`        `}
`        `return $args;
`    `}

}
```

### Étapes principales :

1. **Déclaration de constantes :**

   1. POST_TYPE pour désigner le CPT ciblé.
   1. SLUG pour définir le nouveau slug de l’URL (ici, temoignages-distributeurs).

1. **Constructeur :**

   1. Utilisation de add_filter pour modifier les arguments du CPT lors de son enregistrement.

1. **Méthode custom_rewrite_rules :**

   1. Modifie l'argument rewrite pour changer le slug du CPT.
   1. Garantit que with_front est à false pour exclure le préfixe des permaliens.

-----

## Partie 3 : Initialisation des classes

Pour que les deux classes fonctionnent correctement, elles doivent être initialisées dans un fichier principal.

### Exemple de fichier principal :

```php 

<?php

// Inclure les fichiers des classes

require_once __DIR__ . '/class-name-domain-cpt.php';
require_once __DIR__ . '/class-name-domain-rewrite.php';

// Initialiser les classes
new Cpt_CPT();
new Cpt_Rewrite();

```

-----

## Points importants

- **Encapsulation :**

  - Toutes les fonctionnalités sont contenues dans des classes, ce qui limite les effets globaux et améliore la maintenabilité.

- **Constantes locales :**

  - Les constantes comme POST_TYPE et SLUG sont utilisées dans les classes respectives et ne polluent pas l’espace global.

- **Modularité :**

  - Les fichiers sont bien séparés pour gérer les différents aspects (enregistrement du CPT et réécriture des URLs).

-----