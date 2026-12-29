# Documentation : Création et Amélioration d'un Custom Post Type (CPT) en WordPress

Cette documentation guide le processus de création d'un Custom Post Type (CPT) en WordPress, ainsi que des améliorations possibles pour rendre l'utilisation du CPT plus flexible, personnalisée et optimisée.

## Table des matières

- [Introduction](#introduction)
- [Création du CPT de base](#création-du-cpt-de-base)
- [Ajout de Taxonomies Personnalisées](#ajout-de-taxonomies-personnalisées)
- [Ajout de Champs Personnalisés](#ajout-de-champs-personnalisés)
- [Gestion des Meta Box (Enregistrement des champs personnalisés)](#gestion-des-meta-box-enregistrement-des-champs-personnalisés)
- [Ajout d'Options via le Customizer](#ajout-doptions-via-le-customizer)
- [Création de Templates Personnalisés pour le CPT](#création-de-templates-personnalisés-pour-le-cpt)
- [Gestion des Capacités (Permissions)](#gestion-des-capacités-permissions)
- [Optimisation du Permalien](#optimisation-du-permalien)
- [Amélioration de la Recherche pour le CPT](#amélioration-de-la-recherche-pour-le-cpt)

-----

## Introduction

Dans cette documentation, nous allons aborder la création d'un Custom Post Type (CPT) en utilisant une approche orientée objet (POO). Nous explorerons également des moyens d'améliorer l'utilisation et la gestion de ce CPT en ajoutant des taxonomies, des champs personnalisés, des options dans le Customizer, des templates, et bien plus.

-----

## Création du CPT de base

La première étape consiste à créer un CPT de base. Cela se fait en utilisant la fonction register_post_type, et nous allons encapsuler cela dans une classe pour une meilleure organisation et un contrôle plus fin.

### Code pour le CPT de base :

```php
class Name_CPT {

`    `const POST_TYPE = 'name-domain';

`    `public function __construct() {
`        `add_action('init', [$this, 'register_cpt']);
`    `}

`    `public function register_cpt() {
`        `$labels = [
`            `'name' => __('Cpts', 'name-domain'),
`            `'singular_name' => __('Cpt', 'name-domain'),
`            `// ... autres labels
`        `];

`        `register_post_type(self::POST_TYPE, [
`            `'labels' => $labels,
`            `'public' => true,
`            `'supports' => ['title', 'editor', 'excerpt', 'thumbnail'],
`            `'show_in_rest' => true,
`            `'menu_icon' => 'dashicons-format-quote',
`        `]);
`    `}
}
```

-----

## Ajout de Taxonomies Personnalisées

Pour mieux organiser le contenu du CPT, nous allons ajouter une taxonomie personnalisée. Cela permet de classifier les témoignages par catégorie ou tout autre critère pertinent.

### Code pour ajouter une taxonomie personnalisée :

```php
class Sc0rpi0V_Cpt_CPT {

`    `const POST_TYPE = 'name-domain';

`    `public function __construct() {
`        `add_action('init', [$this, 'register_cpt']);
`        `add_action('init', [$this, 'register_taxonomy']);
`    `}

`    `public function register_cpt() {
`        `// ... Code pour enregistrer le CPT
`    `}

`    `public function register_taxonomy() {

`        `$labels = [
`            `'name' => __('CPT Categories', 'name-domain'),
`            `'singular_name' => __('CPT Category', 'name-domain'),
`        `];

`        `register_taxonomy('cpt_category', self::POST_TYPE, [
`            `'labels' => $labels,
`            `'hierarchical' => true,
`            `'show_ui' => true,
`            `'show_in_rest' => true, // Activer pour Gutenberg
`            `'rewrite' => ['slug' => 'cpt-category'],
`        `]);
`    `}
}
```

-----

## Ajout de Champs Personnalisés
Les champs personnalisés (meta fields) permettent d\'ajouter des informations supplémentaires à chaque témoignage. Par exemple, nous pouvons ajouter un champ pour la note du témoignage.

### Code pour ajouter des champs personnalisés :

```php 
public function add_custom_meta_box() {

`    `add_meta_box(
`        `'cpt_rating',
`        `__('Cpt Rating', 'name-domain'),
`        `[$this, 'render_meta_box'],
`        `self::POST_TYPE,
`        `'side',
`        `'high'
`    `);
}

public function render_meta_box($post) {

`    `$rating = get_post_meta($post->ID, '_cpt_rating', true);
`    `?>
`    `<label for="cpt_rating"><?php _e('Rating', 'name-domain'); ?></label>
`    `<input type="number" name="cpt_rating" id="cpt_rating" value="<?php echo esc_attr($rating); ?>" min="1" max="5" />
`    `<?php

}
```

-----

## Gestion des Meta Box (Enregistrement des champs personnalisés)

Lorsque l'utilisateur remplit les champs personnalisés dans l'interface d'édition, il faut enregistrer les données.

### Code pour enregistrer les champs personnalisés :

```php 
public function save_meta_box($post_id) {

`    `if (isset($_POST['cpt_rating'])) {
`        `update_post_meta($post_id, '_cpt_rating', sanitize_text_field($_POST['cpt_rating']));
`    `}

}
```

-----

## Ajout d'Options via le Customizer

Le Customizer permet aux utilisateurs de personnaliser l'apparence de leur site, y compris la manière dont les témoignages sont affichés. Par exemple, ajouter une option pour choisir combien de témoignages afficher.

### Code pour ajouter une option dans le Customizer :

```php 

public function __construct() {

`    `add_action('init', [$this, 'register_cpt']);

`    `add_action('customize_register', [$this, 'add_customizer_settings']);

}

public function add_customizer_settings($wp_customize) {

`    `$wp_customize->add_section('cpt_section', [
`        `'title' => __('Cpt Settings', 'name-domain'),
`        `'priority' => 30,
`    `]);

`    `$wp_customize->add_setting('cpt_count', [
`        `'default' => 5,
`        `'sanitize_callback' => 'absint',
`    `]);

`    `$wp_customize->add_control('cpt_count', [
`        `'label' => __('Number of Cpts to Display', 'name-domain'),
`        `'section' => 'cpt_section',
`        `'type' => 'number',
`    `]);

}
```

-----

## Création de Templates Personnalisés pour le CPT

WordPress utilise des templates pour afficher les contenus. Nous pouvons créer des templates personnalisés pour afficher les témoignages.

- **single-name-domain.php** : Template pour afficher un témoignage individuel.
- **archive-name-domain.php** : Template pour afficher une liste de témoignages.

### Exemple de code pour un template :

```php 
// Dans single-name-domain.php

get_header();

if (have_posts()) : while (have_posts()) : the_post();

`    `?>
`    `<div class="cpt">
`        `<h2><?php the_title(); ?></h2>
`        `<div class="cpt-content"><?php the_content(); ?></div>
`        `<p><strong>Rating:</strong> <?php echo get_post_meta(get_the_ID(), '_cpt_rating', true); ?></p>
`    `</div>
`    `<?php

endwhile; endif;

get_footer();
```

-----

## Gestion des Capacités (Permissions)

Tu peux définir des capacités personnalisées pour contrôler les permissions des utilisateurs pour ce CPT.

### Exemple de code pour définir des capacités personnalisées :

```php 

public function register_cpt() {

`    `$args = [
`        `'labels' => $labels,
`        `'public' => true,
`        `'capability_type' => 'cpt',
`        `'map_meta_cap' => true,
`        `'capabilities' => [
`            `'edit_post' => 'edit_cpt',
`            `'read_post' => 'read_cpt',
`            `'delete_post' => 'delete_cpt',
`        `],
`    `];

`    `register_post_type(self::POST_TYPE, $args);

}
```

-----

## Optimisation du Permalien

Pour garantir que les permaliens du CPT sont bien configurés, nous pouvons flush les règles de réécriture après l'enregistrement.

### Code pour flush les règles de réécriture :

```php 

public function flush_rewrite_rules() {

`    `flush_rewrite_rules();

}
```

-----
## Amélioration de la Recherche pour le CPT


Si tu souhaites inclure ton CPT dans la recherche de WordPress, tu peux modifier la requête de recherche pour qu'elle inclue ton CPT.

### Code pour modifier la requête de recherche :

```php 

public function modify_search_query($query) {

`    `if (!is_admin() && $query->is_main_query()) {
`        `if (is_search()) {
`            `$query->set('post_type', 'name-domain');
`        `}
`    `}

}

add_action('pre_get_posts', 'modify_search_query');
``` 

-----

## Conclusion

En suivant ces étapes, tu as créé un Custom Post Type puissant et flexible dans WordPress. Tu as également ajouté plusieurs fonctionnalités et améliorations pour personnaliser le comportement et l'affichage du CPT, en utilisant des taxonomies, des champs personnalisés, des options dans le Customizer, des templates personnalisés, et bien plus. Cette approche orientée objet rend le code plus modulaire et maintenable, tout en respectant les bonnes pratiques de WordPress.

-----