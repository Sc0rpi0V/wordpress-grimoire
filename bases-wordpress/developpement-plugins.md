# Développement de plugins WordPress

## 3.1. Pourquoi créer un plugin ?

Les plugins sont des extensions qui permettent d’ajouter ou de modifier des fonctionnalités d’un site WordPress **sans altérer le code du thème**. Cela offre plusieurs avantages :

- **Portabilité** : Les fonctionnalités restent intactes même si le thème est modifié ou remplacé.
- **Modularité** : Les fonctionnalités peuvent être activées ou désactivées indépendamment.
- **Maintenance** : Le code des fonctionnalités est séparé du thème, facilitant les mises à jour et la gestion des versions.

---

## 3.2. Structure d’un plugin

Un plugin WordPress est constitué d’un répertoire dédié contenant au moins un fichier principal PHP. Voici une structure simple :

### Exemple de structure :
```
/wp-content/plugins/mon-plugin/
    mon-plugin.php
    README.txt (optionnel)
```

### Exemple de fichier principal (`mon-plugin.php`) :

```php
<?php
/*
Plugin Name: Mon Plugin
Description: Un plugin simple.
Version: 1.0
Author: Moi
*/

// Code du plugin ici
```

### Métadonnées obligatoires dans l’en-tête du plugin :
- `Plugin Name` : Le nom du plugin.
- `Description` : Une brève description.
- `Version` : La version actuelle du plugin.
- `Author` : Le nom de l’auteur.

Ces informations permettent à WordPress de détecter et d’afficher le plugin dans le tableau de bord.

---

## 3.3. Pratiques de développement

Lors de la création de plugins, il est important de suivre les meilleures pratiques pour garantir la sécurité, la compatibilité et la maintenabilité.

### 1. Utilisation des hooks
Les hooks sont essentiels dans le développement WordPress. Ils permettent d’ajouter ou de modifier des fonctionnalités.

#### Exemple avec `add_action` :
```php
function ajouter_message_bienvenue() {
    echo '<p>Bienvenue sur mon site !</p>';
}
add_action('wp_footer', 'ajouter_message_bienvenue');
```

#### Exemple avec `add_filter` :
```php
function modifier_titre($titre) {
    return $titre . ' - Site WordPress';
}
add_filter('the_title', 'modifier_titre');
```

---

### 2. Enregistrer des shortcodes
Les shortcodes permettent d'insérer facilement des contenus dynamiques dans les articles et les pages.

#### Exemple :
```php
// Déclaration du shortcode
add_shortcode('mon_shortcode', 'fonction_shortcode');

// Fonction associée
function fonction_shortcode($atts) {
    return "Contenu généré par le shortcode";
}
```

Une fois le plugin activé, vous pouvez utiliser `[mon_shortcode]` dans vos contenus pour afficher le contenu généré.

---

### 3. Sécuriser les formulaires et les requêtes
La sécurité est une priorité dans le développement WordPress. Voici deux pratiques courantes :

#### a) Utilisation de `wp_nonce_field` :
Ajoutez un champ nonce à vos formulaires pour prévenir les attaques CSRF (Cross-Site Request Forgery).

```php
function afficher_formulaire() {
    echo '<form method="post">';
    wp_nonce_field('action_nonce', 'nom_du_nonce');
    echo '<input type="text" name="mon_champ">';
    echo '<button type="submit">Envoyer</button>';
    echo '</form>';
}
```

#### b) Vérification avec `check_admin_referer` :
Dans le traitement du formulaire, vérifiez que le nonce est valide :

```php
if (isset($_POST['nom_du_nonce']) && check_admin_referer('action_nonce', 'nom_du_nonce')) {
    // Le formulaire est sécurisé, vous pouvez traiter les données
    $valeur = sanitize_text_field($_POST['mon_champ']);
    echo 'Valeur sécurisée : ' . $valeur;
} else {
    wp_die('Requête non sécurisée.');
}
```