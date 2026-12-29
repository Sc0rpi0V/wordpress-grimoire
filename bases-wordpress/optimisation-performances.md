# 11. Optimisation des performances WordPress

L'optimisation des performances est cruciale pour améliorer l'expérience utilisateur et le SEO. Ce guide couvre les principales techniques d'optimisation.

## 11.1. Mise en cache

### Plugins de cache recommandés

1. **Solutions Premium**
   - WP Rocket (solution complète)
   - Swift Performance

2. **Solutions Gratuites**
   - W3 Total Cache
   - WP Super Cache
   - LiteSpeed Cache

### Cache des requêtes avec l'API Transients

```php
// Exemple basique de mise en cache avec Transients
$donnees = get_transient('mon_cache');

if (!$donnees) {
    // Votre logique pour obtenir les données
    $donnees = 'Contenu dynamique ici';
    
    // Mise en cache pour une heure
    set_transient('mon_cache', $donnees, HOUR_IN_SECONDS);
}

echo $donnees;

// Exemple plus élaboré avec des requêtes de base de données
function get_posts_populaires() {
    $cache_key = 'posts_populaires';
    $posts = get_transient($cache_key);
    
    if (false === $posts) {
        $posts = new WP_Query([
            'posts_per_page' => 5,
            'meta_key' => 'post_views',
            'orderby' => 'meta_value_num',
            'order' => 'DESC'
        ]);
        
        set_transient($cache_key, $posts, DAY_IN_SECONDS);
    }
    
    return $posts;
}
```

## 11.2. Optimisation des requêtes SQL

### Bonnes pratiques pour les requêtes

```php
// Exemple de requête optimisée
$args = array(
    'post_type' => 'portfolio',
    'posts_per_page' => 5,
    'no_found_rows' => true, // Optimisation pour pagination
    'update_post_term_cache' => false, // Désactive le cache des termes si non nécessaire
    'update_post_meta_cache' => false, // Désactive le cache des meta si non nécessaire
    'meta_query' => array(
        array(
            'key' => 'statut',
            'value' => 'actif',
            'compare' => '='
        ),
    ),
);

$query = new WP_Query($args);
```

### Outils de monitoring
- Query Monitor
- Debug Bar
- New Relic
- MySQL Slow Query Log

## 11.3. Optimisation des assets (CSS et JS)

### Gestion des scripts et styles

```php
function charger_assets() {
    // Charger les styles
    wp_enqueue_style(
        'theme-css',
        get_stylesheet_uri(),
        array(),
        filemtime(get_stylesheet_directory() . '/style.css')
    );

    // Charger les scripts
    wp_enqueue_script(
        'theme-js',
        get_template_directory_uri() . '/js/main.js',
        array('jquery'),
        filemtime(get_template_directory() . '/js/main.js'),
        true
    );

    // Désactiver des scripts sur certaines pages
    if (!is_page('contact')) {
        wp_dequeue_script('contact-form-7');
    }
}
add_action('wp_enqueue_scripts', 'charger_assets');
```

### Techniques d'optimisation
1. **Minification**
   - Utiliser des outils comme Terser pour JS
   - Utiliser des outils comme CSSNano pour CSS

2. **Concaténation**
   - Combiner les fichiers CSS
   - Combiner les fichiers JavaScript

3. **Chargement conditionnel**
   ```php
   // Charger des scripts uniquement sur certaines pages
   if (is_singular('portfolio')) {
       wp_enqueue_script('portfolio-slider');
   }
   ```

## 11.4. Optimisation des images

### Configuration du lazy loading

```php
// Activer le lazy loading natif
add_filter('wp_lazy_loading_enabled', '__return_true');

// Personnaliser le lazy loading
function personnaliser_lazy_loading($attr, $attachment = null) {
    $attr['loading'] = 'lazy';
    $attr['decoding'] = 'async';
    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'personnaliser_lazy_loading');
```

### Techniques d'optimisation d'images

1. **Compression automatique**
   - Utiliser des services comme TinyPNG
   - Implémenter des plugins comme Imagify ou ShortPixel

2. **Dimensionnement adaptatif**
   ```php
   // Définir des tailles d'images personnalisées
   add_image_size('portfolio-thumbnail', 400, 300, true);
   add_image_size('portfolio-full', 1200, 900, false);
   ```

3. **Format d'image moderne**
   - Utiliser WebP quand possible
   - Fournir des fallbacks pour les navigateurs anciens

### Bonnes pratiques générales

1. **Surveillance des performances**
   - Utiliser des outils comme GTmetrix
   - Surveiller les temps de chargement
   - Analyser régulièrement les logs

2. **Maintenance régulière**
   - Nettoyer la base de données
   - Optimiser les tables
   - Vérifier les index

3. **Configuration serveur**
   - Activer la compression GZIP
   - Configurer le cache navigateur
   - Utiliser PHP 7.4+ pour de meilleures performances