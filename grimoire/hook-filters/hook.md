# Hooks d'Action WordPress

## 1. Hooks du cycle de vie des thèmes et plugins

### `after_setup_theme`
- **Description** : S'exécute après le chargement du thème.
- **Utilisation** :
    ```php
    add_action('after_setup_theme', function() {
        add_theme_support('post-thumbnails');
    });
    ```

### `init`
- **Description** : Déclenché après l'initialisation de WordPress.
- **Utilisation** :
    ```php
    add_action('init', function() {
        register_post_type('custom_post', [
            'label' => 'Custom Post',
            'public' => true,
        ]);
    });
    ```

### `admin_menu`
- **Description** : Utilisé pour ajouter des éléments dans le menu d'administration.
- **Utilisation** :
    ```php
    add_action('admin_menu', function() {
        add_menu_page('Custom Page', 'Custom Menu', 'manage_options', 'custom-slug', 'custom_page_callback');
    });
    ```

### `wp_enqueue_scripts`
- **Description** : Permet d'inclure des scripts et styles côté front-end.
- **Utilisation** :
    ```php
    add_action('wp_enqueue_scripts', function() {
        wp_enqueue_style('my-theme-style', get_stylesheet_uri());
    });
    ```

---

## 2. Hooks pour les utilisateurs et l'authentification

### `wp_login`
- **Description** : Déclenché après la connexion d'un utilisateur.
- **Utilisation** :
    ```php
    add_action('wp_login', function($user_login) {
        error_log("L'utilisateur $user_login vient de se connecter.");
    });
    ```

### `user_register`
- **Description** : Déclenché après l'enregistrement d'un utilisateur.
- **Utilisation** :
    ```php
    add_action('user_register', function($user_id) {
        update_user_meta($user_id, 'welcome_email_sent', true);
    });
    ```

---

## 3. Hooks pour le contenu

### `save_post`
- **Description** : Déclenché après l'enregistrement d'un post.
- **Utilisation** :
    ```php
    add_action('save_post', function($post_id, $post, $update) {
        update_post_meta($post_id, '_custom_meta_key', 'value');
    });
    ```

### `wp_insert_post`
- **Description** : Déclenché après l'insertion d'un post.
- **Utilisation** :
    ```php
    add_action('wp_insert_post', function($post_id, $post, $update) {
        // Logique après insertion.
    });
    ```

---

## 4. Hooks pour Gutenberg (FSE)

### `enqueue_block_editor_assets`
- **Description** : Permet d’ajouter des scripts pour l’éditeur de blocs.
- **Utilisation** :
    ```php
    add_action('enqueue_block_editor_assets', function() {
        wp_enqueue_script('custom-editor-script', get_template_directory_uri() . '/editor.js', ['wp-blocks']);
    });
    ```

### `enqueue_block_assets`
- **Description** : Permet d’ajouter des scripts et styles communs pour l’éditeur et le front-end.
- **Utilisation** :
    ```php
    add_action('enqueue_block_assets', function() {
        wp_enqueue_style('custom-block-style', get_template_directory_uri() . '/block-style.css');
    });
    ```

### `register_block_type`
- **Description** : Permet de personnaliser ou d’ajouter un type de bloc lors de son enregistrement.
- **Utilisation** :
    ```php
    add_action('register_block_type', function($block_name, $args) {
        // Modifier les arguments du bloc ici.
        return $args;
    }, 10, 2);
    ```

### `render_block`
- **Description** : Permet de modifier dynamiquement la sortie HTML d’un bloc.
- **Utilisation** :
    ```php
    add_action('render_block', function($block_content, $block) {
        if ($block['blockName'] === 'core/paragraph') {
            return '<div class="custom-wrapper">' . $block_content . '</div>';
        }
        return $block_content;
    }, 10, 2);
    ```

### `rest_pre_insert_block`
- **Description** : Déclenché avant qu’un bloc ne soit inséré via l’API REST.
- **Utilisation** :
    ```php
    add_action('rest_pre_insert_block', function($prepared_block, $request) {
        // Logique de traitement avant insertion.
        return $prepared_block;
    }, 10, 2);
    ```

---

## 5. Actions exécutées lors d'une requête typique

### Description
Ces actions sont appelées lorsqu'un utilisateur connecté ouvre la page d'accueil. Cette liste peut être obsolète et ne montrer que la première occurrence de chaque action. Les thèmes et plugins peuvent entraîner des appels multiples ou à des moments différents pour une même action. Cette liste doit être vue comme un guide approximatif de l'ordre d'exécution des actions WordPress, et non comme une spécification rigoureuse.

> **Note :** Les actions sont appelées avec la fonction `do_action()`, sauf celles marquées (ref array), qui sont appelées avec la fonction `do_action_ref_array()`.

### Liste des actions

1. **`muplugins_loaded`** : Après le chargement des must-use plugins.
2. **`registered_taxonomy`** : Pour les taxonomies comme `category`, `post_tag`, etc.
3. **`registered_post_type`** : Pour les types de post comme `post`, `page`, etc.
4. **`plugins_loaded`** : Après le chargement des plugins actifs et avant les fonctions pluggables.
5. **`sanitize_comment_cookies`** : Lors de la sanitation des cookies de commentaires.
6. **`setup_theme`** : Avant le chargement du thème.
7. **`load_textdomain`** : Pour le domaine par défaut.
8. **`after_setup_theme`** : Utilisé pour initialiser les options et paramètres du thème. Première action disponible pour les thèmes, déclenchée après le chargement du fichier `functions.php`.
9. **`auth_cookie_malformed`**
10. **`auth_cookie_valid`**
11. **`set_current_user`**
12. **`init`** : Typiquement utilisé par les plugins pour s'initialiser. L'utilisateur courant est authentifié à ce stade.
    - **`widgets_init`** : Utilisé pour enregistrer les sidebars, prioritaire à 1.
    - **`register_sidebar`** : Pour chaque zone de sidebar ou de pied de page.
    - **`wp_register_sidebar_widget`** : Pour chaque widget.
13. **`wp_default_scripts`** *(ref array)*
14. **`wp_default_styles`** *(ref array)*
15. **`admin_bar_init`**
16. **`add_admin_bar_menus`**
17. **`wp_loaded`** : Après le chargement complet de WordPress.
18. **`parse_request`** : Permet de manipuler la gestion des requêtes HTTP *(ref array)*.
19. **`send_headers`** : Permet de personnaliser les headers HTTP *(ref array)*.
20. **`parse_query`** : Après la définition des variables de requête *(ref array)*.
21. **`pre_get_posts`** : Expose les variables de requête avant exécution *(ref array)*.
22. **`posts_selection`** : Utilisé par les plugins de cache.
23. **`wp`** : Après la mise en place de l'objet WP *(ref array)*.
24. **`template_redirect`** : Avant de déterminer quel template charger.
25. **`get_header`** : Avant de charger le fichier de template de l'en-tête.
26. **`wp_enqueue_scripts`** : Lors de l'enfilement des scripts et styles.
27. **`twentyeleven_enqueue_color_scheme`** : (Spécifique au thème Twenty Eleven.)
28. **`wp_head`** : Permet d'insérer des scripts ou données dans la balise `<head>` du front-end.
29. **`wp_print_styles`** : Avant l'affichage des styles en file d'attente.
30. **`wp_print_scripts`** : Avant l'affichage des scripts en file d'attente.
31. **`get_search_form`**
32. **`loop_start`** *(ref array)*
33. **`the_post`** *(ref array)* : Permet de modifier l'objet post immédiatement après la requête.
34. **`get_template_part_content`** : Partie de template pour le contenu.
35. **`loop_end`** *(ref array)*
36. **`get_sidebar`** : Avant de charger le fichier de template de la barre latérale.
37. **`dynamic_sidebar`** : Avant l'exécution du callback d'affichage d'un widget.
38. **`pre_get_comments`** *(ref array)*
39. **`wp_meta`** : Avant d'afficher le contenu dans la barre latérale.
40. **`get_footer`** : Avant de charger le fichier de template du pied de page.
41. **`get_sidebar`** : Avant de charger le fichier de template de la barre latérale.
42. **`twentyeleven_credits`** : (Spécifique au thème Twenty Eleven.)
43. **`wp_footer`** : Avant de déterminer quel template charger.
44. **`wp_print_footer_scripts`** : Lors de l'impression des scripts dans le pied de page.
45. **`admin_bar_menu`** *(ref array)*
46. **`wp_before_admin_bar_render`** : Avant le rendu de la barre d'administration.
47. **`wp_after_admin_bar_render`** : Après le rendu de la barre d'administration.
48. **`shutdown`** : Avant que l'exécution PHP ne se termine.

---

## 6. Requête d'une Page d'Administration

### Description
Ces actions sont exécutées lorsqu'un utilisateur connecté ouvre une page d'administration, comme la page des posts. Chaque page d'administration dispose de son propre ensemble d'actions, selon le but de la page et les plugins installés. Ce guide présente seulement la première fois qu'une action est appelée, et dans de nombreux cas, aucune fonction n'est accrochée à l'action. Cette liste doit être vue comme une ligne directrice et non comme une spécification définitive.

Chaque action est généralement appelée via la fonction `do_action()`, sauf celles marquées comme `(ref array)` qui sont appelées via `do_action_ref_array()`.

### Liste des actions

- **muplugins_loaded** : Après que les plugins must-use (plugins obligatoires) sont chargés.

- **registered_taxonomy** : Lors de l'enregistrement des taxonomies comme `category`, `post_tag`, etc.

- **registered_post_type** : Lors de l'enregistrement des types de posts comme `post`, `page`, etc.

- **plugins_loaded** : Après que les plugins actifs et les fonctions pluggables sont chargées.

- **sanitize_comment_cookies** : Pour la validation des cookies de commentaires.

- **setup_theme** : Après l'initialisation de l'environnement du thème, mais avant que le thème ne soit configuré.

- **load_textdomain** : Chargement des fichiers de traduction pour un domaine spécifique (par exemple, le domaine `default` ou `twentyeleven`).

- **after_setup_theme** : Après l'initialisation du thème, à ce moment l'utilisateur actuel n'est pas encore authentifié.

- **auth_cookie_valid** : Vérifie la validité du cookie d'authentification.

- **set_current_user** : Définit l'utilisateur actuel dans l'administration de WordPress.

- **init** : Utilisé principalement par les plugins pour s'initialiser. À ce stade, l'utilisateur est déjà authentifié.

  - **widgets_init** :   Utilisé pour enregistrer des sidebars. Cette action se déclenche à `init` avec une priorité de 1.

  - **register_sidebar** : Pour chaque sidebar enregistrée.

  - **wp_register_sidebar_widget** : Pour chaque widget enregistré dans une sidebar.

  - **wp_default_scripts** (ref array) : Pour l'enregistrement des scripts par défaut dans l'administration.

  - **wp_default_styles** (ref array) : Pour l'enregistrement des styles par défaut dans l'administration.

- **admin_bar_init** : Initialisation de la barre d'administration.

- **add_admin_bar_menus** : Ajout des menus à la barre d'administration.

### Chargement de WordPress et préparation de l'administration

- **wp_loaded** : Après que WordPress soit entièrement chargé.

- **auth_cookie_valid** : Vérifie que le cookie d'authentification est valide.

- **auth_redirect** : Redirection si l'utilisateur n'est pas authentifié.

- **_admin_menu** : Voir aussi `_user_admin_menu`, `_network_admin_menu`.

- **admin_menu** : Voir aussi `user_admin_menu`, `network_admin_menu`. Déclenchement de la génération du menu d'administration.

- **admin_init** : Initialisation spécifique à l'administration.

- **current_screen** : Chargement de l'objet `current_screen` qui fournit des informations sur la page d'administration actuellement affichée.

- **load-{$page_hook}** : Chargement de la page d'administration spécifique, par exemple, `load-edit.php` pour la page des posts.

- **send_headers** : Permet d'ajouter des en-têtes HTTP personnalisés.

- **pre_get_posts** : Expose l'objet `query_vars` avant l'exécution de la requête pour les posts. (ref array)

- **posts_selection** : Après la sélection des posts dans l'administration.

- **wp** : Après la configuration complète de l'objet WordPress (ref array).

- **admin_xml_ns** : Déclare des espaces de noms XML dans l'administration.

- **admin_enqueue_scripts** : Action pour l'enregistrement et l'ajout des scripts CSS/JS dans l'administration.

- **admin_print_styles-{$hook_suffix}** : Pour imprimer les styles spécifiques à un hook d'administration.

- **admin_print_styles** : Imprime tous les styles de l'administration.

- **admin_print_scripts-{$hook_suffix}** : Pour imprimer les scripts spécifiques à un hook d'administration.

- **admin_print_scripts** : Imprime tous les scripts de l'administration.

- **wp_print_scripts** : Imprime tous les scripts nécessaires sur la page admin.

- **admin_head-{$hook_suffix}** : Action pour insérer du contenu dans l'en-tête de la page d'administration spécifique au hook.

- **admin_head** : Action pour insérer du contenu dans l'en-tête de la page d'administration.

- **admin_menu** : Déclenchement de l'affichage du menu d'administration.

- **in_admin_header** : Action avant l'affichage de l'en-tête de l'administration.

- **admin_notices** : Affiche les notifications dans l'administration.

- **all_admin_notices** : Affiche toutes les notifications d'administration.

- **restrict_manage_posts** : Permet d'ajouter des champs de filtrage supplémentaires dans la liste des posts.

- **the_post** (ref array) : Utilisé pour chaque post sur une page d'administration.

- **pre_user_query** (ref array) : Avant d'exécuter une requête d'utilisateur dans l'administration.

### Pied de page et fin d'exécution

- **in_admin_footer** : Action avant l'affichage du pied de page de l'administration.

- **admin_footer** : Affiche le pied de page dans l'administration.

- **admin_bar_menu** (ref array) : Pour ajouter ou modifier des éléments dans le menu de la barre d'administration.

- **wp_before_admin_bar_render** : Avant que la barre d'administration ne soit rendue.

- **wp_after_admin_bar_render** : Après que la barre d'administration ait été rendue.

- **admin_print_footer_scripts** : Permet d'ajouter des scripts dans le pied de page de l'administration.

- **admin_footer-{$hook_suffix}** : Action pour le pied de page spécifique à une page d'administration.

- **shutdown** : La fin de l'exécution PHP, juste avant que WordPress ne termine son processus.

- **wp_dashboard_setup** : Permet de personnaliser le tableau de bord de l'administration.

---

## 7. Actions liées aux posts, pages, pièces jointes et catégories (Administration)

- **post_submitbox_misc_actions**  
  S'exécute lorsque la page d'édition d'un post est générée pour ajouter du contenu (par exemple, des champs) dans la boîte de soumission (où se trouve le bouton de publication).  
  *Pas d'arguments de fonction.*

- **add_attachment**  
  S'exécute lorsqu'un fichier attaché est ajouté pour la première fois à la base de données.  
  *Arguments de la fonction : ID de l'attachement.*

- **add_category**  
  Identique à `create_category`.  
  *Arguments : ID de la catégorie.*

- **{$taxonomy}_add_form_fields**  
  S'exécute lorsqu'un formulaire d'ajout de terme de taxonomie est créé dans l'administration. Cela permet d'ajouter un champ dans ce formulaire avant le bouton de soumission.  
  *Exemple : `category_add_form_fields` pour ajouter un champ à la page d'ajout de catégories.*

- **{$taxonomy}_edit_form**  
  S'exécute lorsqu'un formulaire d'édition de terme de taxonomie est créé dans l'administration. Cela permet d'ajouter un champ personnalisé dans ce formulaire.  
  *Exemple : `category_edit_form`.*

- **clean_post_cache**  
  S'exécute lorsque le cache d'un post est nettoyé.  
  *Arguments de la fonction : ID du post.*  
  *Voir la fonction `clean_post_cache()`.*
  
- **create_{$taxonomy}**  
  S'exécute lorsqu'un nouveau terme de taxonomie est créé.  
  *Arguments de la fonction : ID du terme.*

- **delete_attachment**  
  S'exécute juste avant qu'un attachement soit supprimé de la base de données.  
  *Arguments de la fonction : ID de l'attachement.*  
  *Avant la version 2.8, ce hook était déclenché après la suppression de l'attachement.*

- **delete_{$taxonomy}**  
  S'exécute juste après qu'un terme de taxonomie soit supprimé de la base de données, et que ses liens/posts soient mis à jour pour supprimer le terme.  
  *Arguments de la fonction : ID du terme.*

- **wp_trash_post**  
  S'exécute lorsqu'un post ou une page est sur le point d'être mis à la corbeille.  
  *Arguments de la fonction : ID du post ou de la page.*

- **trashed_post**  
  S'exécute juste après qu'un post ou une page ait été mis à la corbeille.  
  *Arguments de la fonction : ID du post ou de la page.*

- **untrash_post**  
  S'exécute juste avant la restauration d'un post ou d'une page.  
  *Arguments de la fonction : ID du post ou de la page.*

- **untrashed_post**  
  S'exécute juste après la restauration d'un post ou d'une page.  
  *Arguments de la fonction : ID du post ou de la page.*

- **before_delete_post**  
  S'exécute lorsqu'un post ou une page est sur le point d'être supprimé. Les commentaires, pièces jointes et métadonnées sont toujours disponibles.  
  *Arguments de la fonction : ID du post ou de la page.*

- **delete_post**  
  S'exécute lorsqu'un post ou une page est sur le point d'être supprimé. Les commentaires, pièces jointes et métadonnées sont déjà supprimés.  
  *Arguments de la fonction : ID du post ou de la page.*

- **deleted_post**  
  S'exécute juste après qu'un post ou une page ait été supprimé.  
  *Arguments de la fonction : ID du post ou de la page.*

- **edit_attachment**  
  S'exécute lorsqu'un attachement est édité ou mis à jour dans la base de données.  
  *Arguments de la fonction : ID de l'attachement.*

- **edit_category**  
  S'exécute lorsqu'une catégorie est mise à jour ou éditée, y compris lorsqu'un post ou un lien de blogroll est ajouté/supprimé ou que ses catégories sont mises à jour (ce qui met à jour le compteur de la catégorie).  
  *Arguments de la fonction : ID de la catégorie.*

- **edit_post**  
  S'exécute lorsqu'un post ou une page est mise à jour ou éditée, y compris lorsqu'un commentaire est ajouté ou mis à jour (ce qui met à jour le compteur de commentaires du post).  
  *Arguments de la fonction : ID du post ou de la page.*

- **pre_post_update**  
  S'exécute juste avant qu'un post ou une page soit mis à jour.  
  *Arguments de la fonction : ID du post ou de la page.*

- **post_updated**  
  S'exécute après qu'un post ou une page soit mis à jour.  
  *Arguments de la fonction : ID du post ou de la page, objet WP_Post avant et après la mise à jour.*

### Actions liées aux transitions de statut des posts

- **transition_post_status**  
  S'exécute lorsqu'une transition de statut de post se produit.  
  *Arguments de la fonction : `$new_status`, `$old_status`, objet `$post`.*

- **{$old_status}to{$new_status}**  
  S'exécute lorsqu'un post change de statut de `$old_status` à `$new_status`.  
  *Arguments de la fonction : objet `$post`.*

- **{$new_status}_{$post->post_type}**  
  S'exécute lorsqu'un post de type `$post_type` est transitionné vers `$status` depuis un autre statut.  
  *Arguments de la fonction : ID du post, objet `$post`.*

### Actions spécifiques aux publications

- **publish_post**  
  S'exécute lorsqu'un post est publié ou lorsqu'il est édité et que son statut est changé en "publié".  
  *Arguments de la fonction : ID du post, objet `$post`.*

- **publish_page**  
  S'exécute lorsqu'une page est publiée ou lorsqu'elle est éditée et que son statut est changé en "publiée".  
  *Arguments de la fonction : ID de la page, objet `$post`.*

- **publish_phone**  
  S'exécute juste après qu'un post ait été ajouté par email.  
  *Argument de la fonction : ID du post.*

### Actions liées à l'enregistrement des posts

- **save_post**  
  S'exécute chaque fois qu'un post ou une page est créé ou mis à jour, que ce soit via un import, un formulaire d'édition, xmlrpc ou un post par email.  
  *Arguments de la fonction : ID du post, objet `$post`.*

- **updated_postmeta**  
  S'exécute lorsqu'un métadonnée a été mise à jour.

- **wp_insert_post**  
  Semblable à `save_post`, s'exécute immédiatement après.

- **xmlrpc_publish_post**  
  S'exécute lorsqu'un post est publié via une requête XMLRPC, ou lorsqu'il est édité via XMLRPC et que son statut est "publié".  
  *Arguments de la fonction : ID du post.*

---

## 8. Actions liées aux taxonomies et aux termes

Ces actions sont exécutées lors de la création, modification, ou suppression de termes et de taxonomies dans WordPress. Elles permettent d'ajouter des fonctionnalités spécifiques aux termes d'une taxonomie ou aux relations entre les objets et les termes.

### Création et ajout de termes

- **create_term**  
  S'exécute après la création d'un nouveau terme, avant que le cache des termes ne soit nettoyé.

- **created_term**  
  S'exécute après la création d'un nouveau terme, et après que le cache des termes ait été nettoyé.

- **create_$taxonomy**  
  S'exécute après la création d'un nouveau terme pour une taxonomie spécifique (remplace `$taxonomy` par le nom de la taxonomie).

- **created_$taxonomy**  
  S'exécute après la création d'un terme dans une taxonomie spécifique, et après le nettoyage du cache des termes pour cette taxonomie.

- **add_term_relationship** (Depuis la version 2.9.0)  
  S'exécute avant l'ajout d'une relation objet-terme. Elle permet d'intercepter cette action avant que la relation ne soit établie.

- **added_term_relationship** (Depuis la version 2.9.0)  
  S'exécute après qu'une relation objet-terme ait été ajoutée à la base de données.

- **set_object_terms** (Depuis la version 2.8.0)  
  S'exécute après que les termes d'un objet aient été définis, c'est-à-dire après qu'un objet ait été associé à des termes.

### Modification et édition de termes

- **edit_terms** (Depuis la version 2.9.0)  
  S'exécute avant la modification des termes spécifiés. Elle est utile pour valider ou modifier des données avant leur sauvegarde.

- **edited_terms**  
  S'exécute après qu'une modification de catégorie/taxonomie ait été sauvegardée dans la base de données.

- **edit_term_taxonomy**  
  S'exécute avant qu'une relation terme-taxonomie ne soit mise à jour.

- **edited_term_taxonomy**  
  S'exécute après qu'une relation terme-taxonomie ait été mise à jour dans la base de données.

- **edit_term_taxonomies** (Depuis la version 2.9.0)  
  S'exécute avant qu'un terme à supprimer ne voie ses enfants réaffectés à un parent.

- **edited_term_taxonomies** (Depuis la version 2.9.0)  
  S'exécute après qu'un terme à supprimer ait vu ses enfants réaffectés à un parent.

- **edit_$taxonomy**  
  S'exécute après qu'un terme ait été modifié dans une taxonomie spécifique (remplace `$taxonomy` par le nom de la taxonomie).

- **edited_$taxonomy**  
  S'exécute après qu'un terme ait été modifié dans une taxonomie spécifique, et après que le cache des termes ait été nettoyé pour cette taxonomie.

### Suppression de termes

- **pre_delete_term** (Depuis la version 4.1.0)  
  S'exécute avant que des modifications ne soient apportées aux posts ou aux termes lors de la suppression d'un terme. Cela permet d'intercepter et de traiter les données avant leur suppression.

- **delete_term_taxonomy** (Depuis la version 2.9.0)  
  S'exécute avant la suppression de l'ID de taxonomie d'un terme dans la base de données, après que les enfants du terme aient été réaffectés.

- **deleted_term_taxonomy** (Depuis la version 2.9.0)  
  S'exécute après la suppression de l'ID de taxonomie d'un terme dans la base de données.

- **delete_term** (Depuis la version 2.5.0)  
  S'exécute après la suppression d'un terme de la base de données, et après le nettoyage du cache. Les paramètres de cette action incluent `$Term_ID`, `$Term_taxonomy_ID`, `$Taxonomy_slug`, et `$already_deleted_term`.

- **delete_$taxonomy** (Depuis la version 2.3.0)  
  S'exécute après la suppression d'un terme dans une taxonomie spécifique (remplace `$taxonomy` par le nom de la taxonomie).

- **delete_term_relationships** (Depuis la version 2.9.0)  
  S'exécute avant la suppression des relations entre un objet et un terme. Cela permet d'intercepter l'action avant qu'elle ne soit effectuée.

- **deleted_term_relationships** (Depuis la version 2.9.0)  
  S'exécute après la suppression des relations entre un objet et un terme.

### Nettoyage du cache

- **clean_object_term_cache** (Depuis la version 2.5.0)  
  S'exécute après le nettoyage du cache des termes associés à un objet spécifique.

- **clean_term_cache** (Depuis la version 2.5.0)  
  S'exécute après le nettoyage du cache des termes de chaque taxonomie. Cela permet de nettoyer les caches lorsque des termes sont modifiés.

### Gestion des termes partagés

- **split_shared_term** (Depuis la version 4.2.0)  
  S'exécute après qu'un terme partagé ait été scindé en deux termes distincts. Ce processus permet de créer deux termes indépendants à partir d'un terme précédemment partagé.

### Actions avant la sauvegarde des données des termes

- **pre_term_{$field}**  
  S'exécute avant qu'une donnée spécifique d'un terme (par exemple, la description du terme) ne soit enregistrée dans la base de données. Par exemple, `pre_term_description` permet d'agir avant que la description d'un terme ne soit sauvegardée.

- **pre_{$taxonomy}_{$field}**  
  S'exécute avant que les données d'un terme dans une taxonomie spécifique soient sauvegardées. Par exemple, `pre_category_description` permet d'agir avant que la description d'une catégorie (dans la taxonomie `category`) ne soit sauvegardée.

---

## 9. Actions liées aux Commentaires, Pingbacks et Trackbacks

Ces actions sont exécutées à différents moments du cycle de vie d'un commentaire, pingback ou trackback dans WordPress. Elles sont utiles pour effectuer des actions personnalisées lorsque certains événements se produisent.

### Commentaires

- **comment_closed**  
  Se déclenche lorsque l'article est marqué comme ne permettant pas les commentaires, tout en essayant d'afficher le formulaire d'entrée des commentaires.  
  *Argument de la fonction d'action : ID de l'article.*

- **comment_id_not_found**  
  Se déclenche lorsque l'ID de l'article n'est pas trouvé en essayant d'afficher les commentaires ou le formulaire d'entrée des commentaires.  
  *Argument de la fonction d'action : ID de l'article.*

- **comment_flood_trigger**  
  Se déclenche lorsqu'une "inondation de commentaires" est détectée, juste avant l'appel à `wp_die` pour arrêter l'acceptation du commentaire.  
  *Arguments de la fonction d'action : heure du commentaire précédent, heure du commentaire actuel.*

- **comment_{$old_status}_to_{$new_status}**  
  Se déclenche lors d'une transition de statut d'un commentaire. Par exemple, lors de la transition d'un commentaire de "en attente" à "approuvé".  
  *Arguments de la fonction d'action : Objet Commentaire.*

- **comment_on_draft**  
  Se déclenche lorsque l'article est un brouillon et qu'on essaie d'afficher le formulaire d'entrée de commentaire ou les commentaires.  
  *Argument de la fonction d'action : ID de l'article.*

- **comment_post**  
  Se déclenche juste après qu'un commentaire soit sauvegardé dans la base de données.  
  *Arguments de la fonction d'action : ID du commentaire, statut d'approbation (spam, ou 0/1 pour non approuvé/approuvé).*

- **edit_comment**  
  Se déclenche après qu'un commentaire ait été mis à jour/édité dans la base de données.  
  *Argument de la fonction d'action : ID du commentaire.*

- **delete_comment**  
  Se déclenche immédiatement avant qu'un commentaire soit supprimé de la base de données.  
  *Argument de la fonction d'action : ID du commentaire.*

- **deleted_comment**  
  Se déclenche immédiatement après qu'un commentaire soit supprimé de la base de données.  
  *Argument de la fonction d'action : ID du commentaire.*

- **trash_comment**  
  Se déclenche immédiatement avant qu'un commentaire soit envoyé dans la corbeille.  
  *Argument de la fonction d'action : ID du commentaire.*

- **trashed_comment**  
  Se déclenche immédiatement après qu'un commentaire soit envoyé dans la corbeille.  
  *Argument de la fonction d'action : ID du commentaire.*

- **untrash_comment**  
  Se déclenche immédiatement avant qu'un commentaire soit restauré depuis la corbeille.  
  *Argument de la fonction d'action : ID du commentaire.*

- **untrashed_comment**  
  Se déclenche immédiatement après qu'un commentaire soit restauré depuis la corbeille.  
  *Argument de la fonction d'action : ID du commentaire.*

- **spam_comment**  
  Se déclenche immédiatement avant qu'un commentaire soit marqué comme spam.  
  *Argument de la fonction d'action : ID du commentaire.*

- **spammed_comment**  
  Se déclenche immédiatement après qu'un commentaire ait été marqué comme spam.  
  *Argument de la fonction d'action : ID du commentaire.*

- **unspam_comment**  
  Se déclenche immédiatement avant qu'un commentaire soit marqué comme non-spam.  
  *Argument de la fonction d'action : ID du commentaire.*

- **unspammed_comment**  
  Se déclenche immédiatement après qu'un commentaire ait été marqué comme non-spam.  
  *Argument de la fonction d'action : ID du commentaire.*

### Pingbacks et Trackbacks

- **pingback_post**  
  Se déclenche lorsqu'un pingback est ajouté à un article.  
  *Argument de la fonction d'action : ID du commentaire.*

- **pre_ping**  
  Se déclenche avant qu'un ping soit complètement traité.  
  *Arguments de la fonction d'action : tableau des liens d'articles à traiter, et les réglages "pung" pour l'article.*

- **trackback_post**  
  Se déclenche lorsqu'un trackback est ajouté à un article.  
  *Argument de la fonction d'action : ID du commentaire.*

### Autres Actions liées aux Commentaires

- **wp_blacklist_check**  
  Se déclenche pour vérifier si un commentaire doit être mis sur liste noire. Vous pouvez exécuter un `wp_die` pour rejeter le commentaire ou peut-être modifier l'un des arguments d'entrée pour qu'il contienne un des mots-clés de la liste noire définie dans les options de WordPress.  
  *Arguments de la fonction d'action : nom de l'auteur, e-mail de l'auteur, URL de l'auteur, texte du commentaire, adresse IP de l'auteur, agent utilisateur de l'auteur (navigateur).*

- **wp_insert_comment**  
  Se déclenche chaque fois qu'un commentaire est créé dans la base de données.

- **wp_set_comment_status**  
  Se déclenche lorsque le statut d'un commentaire change.  
  *Arguments de la fonction d'action : ID du commentaire, chaîne de statut indiquant le nouveau statut ("delete", "approve", "spam", "hold").*

---

## 10. Actions liées aux Templates dans WordPress

Ces actions permettent de personnaliser ou d'ajouter des fonctionnalités pendant le rendu des templates dans WordPress. Elles sont particulièrement utiles pour intervenir sur l'affichage du site, l'enregistrement des thèmes, et le chargement des éléments de la page.

### Initialisation et Mise en Place du Thème

- **after_setup_theme**  
  Se déclenche lors de l'initialisation d'un thème. Elle est généralement utilisée pour effectuer des actions de base, comme l'enregistrement des fonctionnalités ou l'initialisation du thème.  
  *Utilisation typique : enregistrer les menus, activer les fonctionnalités du thème, etc.*

- **switch_theme**  
  Se déclenche lorsque le thème du blog est changé.  
  *Argument de la fonction d'action : nom du nouveau thème.*  
  *Note : si elle est utilisée dans un thème, elle ne fonctionne que si le thème qui ajoute l'action est celui qui est désactivé.*

- **after_switch_theme**  
  Se déclenche lorsque le thème du blog est changé.  
  *Argument de la fonction d'action : nom du nouveau thème.*  
  *Note : si elle est utilisée dans un thème, elle ne fonctionne que si le thème qui ajoute l'action est celui qui est activé. Cela peut être utilisé pour exécuter du code lorsque le thème est activé.*

- **load-themes.php**  
  Se déclenche lorsque le thème est activé ou désactivé, c'est-à-dire lors du changement de thème.

### Affichage et Structure des Templates

- **get_footer**  
  Se déclenche lorsque le template appelle la fonction `get_footer()`, juste avant que le fichier `footer.php` ne soit chargé.

- **get_header**  
  Se déclenche lorsque le template appelle la fonction `get_header()`, juste avant que le fichier `header.php` ne soit chargé.

- **template_redirect**  
  Se déclenche avant que le fichier de template à utiliser pour afficher la page demandée soit déterminé.  
  *Utilisation typique : rediriger les utilisateurs avant de charger le template.*

- **wp_footer**  
  Se déclenche lorsque le template appelle la fonction `wp_footer()`, généralement près du bas de la page du blog. Cela permet aux plugins d'ajouter des scripts ou du contenu juste avant la fermeture de la balise `</body>`.

- **wp_head**  
  Se déclenche lorsque le template appelle la fonction `wp_head()`. Cette action est généralement placée en haut du template, entre les balises `<head>` et `</head>`.  
  *Utilisation typique : inclure des métadonnées, des liens CSS, des scripts JavaScript, etc.*

- **wp_meta**  
  Se déclenche lorsque le fichier `sidebar.php` appelle la fonction `wp_meta()`, permettant aux plugins d'ajouter du contenu dans la barre latérale.

- **wp_print_scripts**  
  Se déclenche juste avant que WordPress imprime les scripts JavaScript enregistrés dans l'en-tête de la page.

### Formulaires et Robots

- **comment_form**  
  Se déclenche en bas du formulaire de commentaires généré par la fonction `comment_form()`, juste avant la fermeture de ce formulaire.

- **comment_form_after**  
  Se déclenche après que le formulaire de commentaires ait été rendu par la fonction `comment_form()`, juste après la fermeture du formulaire.

- **do_robots**  
  Se déclenche lorsque le fichier template détermine qu'une requête pour `robots.txt` est effectuée.

- **do_robotstxt**  
  Se déclenche dans la fonction `do_robots()` avant l'impression des listes `Disallow` dans le fichier `robots.txt`.

### Autres

- **after_setup_theme**  
  Se déclenche lors de l'initialisation du thème, permettant l'enregistrement de fonctionnalités spécifiques et la configuration de certains éléments.

--

## 11. Actions Administratives dans WordPress

Ces actions sont utilisées dans l'administration de WordPress pour interagir avec les options, les utilisateurs, les plugins, et les autres éléments du tableau de bord.

### Activation et Désactivation des Plugins

- **activate_{$plugin}**  
  Se déclenche lorsque le plugin est activé pour la première fois.  
  *Voir : `register_activation_hook` pour plus de détails.*

- **deactivate_{$plugin}**  
  Se déclenche lorsque le plugin est désactivé.

### Gestion des Options

- **add_option_{$option}**  
  Se déclenche après qu'une option ait été ajoutée via `add_option()`.  
  *Arguments : nom de l'option, valeur de l'option.*

- **add_option**  
  Se déclenche avant qu'une option ne soit ajoutée dans la base de données.

- **added_option**  
  Se déclenche après qu'une option ait été ajoutée.

- **delete_option_{$option}**  
  Se déclenche après qu'une option ait été supprimée via `delete_option()`.  
  *Arguments : nom de l'option.*

- **delete_option**  
  Se déclenche avant qu'une option ne soit supprimée de la base de données.

- **deleted_option**  
  Se déclenche après qu'une option ait été supprimée.

- **update_option_{$option}**  
  Se déclenche après qu'une option ait été mise à jour via `update_option()`.  
  *Arguments : ancienne valeur, nouvelle valeur de l'option.*

- **update_option**  
  Se déclenche avant qu'une option ne soit mise à jour dans la base de données.

- **updated_option**  
  Se déclenche après qu'une option ait été mise à jour.

### Administration des Utilisateurs

- **delete_user**  
  Se déclenche lorsque l'utilisateur est supprimé.  
  *Arguments : ID de l'utilisateur.*

- **profile_update**  
  Se déclenche lorsque le profil d'un utilisateur est mis à jour.  
  *Argument : ID de l'utilisateur.*

- **user_register**  
  Se déclenche lorsque le profil d'un utilisateur est créé pour la première fois.  
  *Argument : ID de l'utilisateur.*

- **user_new_form**  
  Se déclenche à la fin de l'écran "Ajouter un nouvel utilisateur".  
  *Argument : chaîne de caractères “add-existing-user” (multisite) ou “add-new-user” (site unique).*

- **user_profile_update_errors**  
  Se déclenche juste avant que les détails mis à jour d'un utilisateur ne soient enregistrés dans la base de données.

- **wpmu_new_user**  
  Se déclenche lorsque le profil d'un utilisateur est créé pour la première fois dans un environnement Multisite.  
  *Argument : ID de l'utilisateur.*  
  *Si ce n'est pas Multisite, utilisez `user_register`.*

### Gestion des Formulaires et des Catégories

- **add_category_form_pre**  
  Se déclenche avant que le formulaire d'ajout de catégorie ne soit affiché dans le menu admin.

- **edit_category_form**  
  Se déclenche après que le formulaire d'édition de catégorie soit affiché (mais avant la fin de la balise `<form>`).

- **edit_category_form_pre**  
  Se déclenche avant que le formulaire d'édition de catégorie ne soit affiché dans le menu admin.

- **edit_tag_form**  
  Se déclenche après que le formulaire d'édition de tag soit affiché (mais avant la fin de la balise `<form>`).

- **edit_tag_form_pre**  
  Se déclenche avant que le formulaire d'édition de tag ne soit affiché dans le menu admin.

### Gestion des Pages et Articles

- **dbx_post_advanced**  
  Se déclenche en bas de la section "Avancé" dans l'écran d'édition d'une page ou d'un article dans le menu admin.

- **dbx_post_sidebar**  
  Se déclenche en bas de la barre latérale dans l'écran d'édition d'une page ou d'un article dans le menu admin.

- **edit_form_top**  
  Se déclenche dans le formulaire avant le titre sur l'écran d'édition d'un post ou d'un type de contenu personnalisé, après les champs cachés.

- **edit_form_after_title**  
  Se déclenche après le titre sur l'écran d'édition d'un post ou d'un type de contenu personnalisé, mais avant la zone de contenu principale.

- **edit_form_after_editor**  
  Se déclenche juste après l'éditeur de post, avant tous les autres blocs meta.

- **edit_form_advanced**  
  Se déclenche juste avant la section "Avancé" dans le formulaire d'édition d'un post.

- **edit_page_form**  
  Se déclenche juste avant la section "Avancé" dans le formulaire d'édition d'une page.

- **edit_user_profile**  
  Se déclenche près de la fin de l'écran d'édition du profil utilisateur.

### Enregistrement et Sécurisation

- **check_passwords**  
  Se déclenche pour valider la double entrée du mot de passe lors de la création d'un nouvel utilisateur.  
  *Arguments : nom d'utilisateur, premier mot de passe, deuxième mot de passe.*

- **password_reset**  
  Se déclenche avant que le mot de passe de l'utilisateur ne soit réinitialisé à un nouveau mot de passe généré aléatoirement.

### Actions AJAX et Autres

- **wp_ajax_{$action}**  
  Se déclenche pour gérer une requête AJAX pour une action non spécifiée.

- **wp_ajax_nopriv_{$action}**  
  Semblable à `wp_ajax_{$action}`, mais pour les utilisateurs non connectés.

- **wp_authenticate**  
  Se déclenche pour authentifier un utilisateur lors de sa connexion.  
  *Arguments : tableau contenant le nom d'utilisateur et le mot de passe.*

- **wp_login**  
  Se déclenche lorsqu'un utilisateur se connecte.

- **wp_logout**  
  Se déclenche lorsqu'un utilisateur se déconnecte.

### Autres Actions dans l'Admin

- **admin_head**  
  Se déclenche dans l'en-tête HTML de l'écran d'administration. Permet d'ajouter des balises meta ou du code supplémentaire dans le `<head>` de l'administration.

- **admin_init**  
  Se déclenche au début de chaque page d'administration avant que la page ne soit rendue.

- **admin_footer**  
  Se déclenche à la fin de l'écran d'administration, à l'intérieur de la balise `<body>`.

- **admin_footer-{$hook_suffix}**  
  Se déclenche à la fin d'une page d'administration spécifique à un plugin.

- **admin_enqueue_scripts**  
  Se déclenche dans l'en-tête HTML pour permettre à un plugin ou un thème d'ajouter des scripts CSS/JavaScript à toutes les pages d'administration.

- **admin_print_scripts**  
  Se déclenche dans l'en-tête HTML pour permettre à un plugin d'ajouter des scripts JavaScript aux pages d'administration.

- **admin_print_styles**  
  Se déclenche dans l'en-tête HTML pour permettre à un plugin d'ajouter des feuilles de style CSS aux pages d'administration.

- **admin_post_{$action}**  
  Se déclenche pour gérer une action POST ou GET non spécifiée dans l'administration.

- **welcome_panel**  
  Permet de cacher le panneau de bienvenue dans le tableau de bord.

- **restrict_manage_posts**  
  Se déclenche avant que la liste des posts à modifier ne soit affichée dans le menu d'administration.
