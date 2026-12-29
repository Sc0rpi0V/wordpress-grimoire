# Filtres WordPress

## 1. Filtres du cycle de vie des thèmes et plugins

### `template_include`
- **Description** : Filtre le fichier de modèle utilisé.
- **Utilisation** :
    ```php
    add_filter('template_include', function($template) {
        if (is_page('custom-page')) {
            $template = locate_template('custom-page-template.php');
        }
        return $template;
    });
    ```

### `theme_mod_$name`
- **Description** : Filtre une valeur spécifique d’une modification de thème.
- **Utilisation** :
    ```php
    add_filter('theme_mod_header_textcolor', function($color) {
        return $color === 'blank' ? '#000000' : $color;
    });
    ```

---

## 2. Filtres pour les utilisateurs et l'authentification

### `authenticate`
- **Description** : Filtre le processus d'authentification.
- **Utilisation** :
    ```php
    add_filter('authenticate', function($user, $username, $password) {
        if ($username === 'banned_user') {
            return new WP_Error('banned_user', 'Cet utilisateur est interdit.');
        }
        return $user;
    }, 10, 3);
    ```

### `login_redirect`
- **Description** : Modifie l’URL de redirection après connexion.
- **Utilisation** :
    ```php
    add_filter('login_redirect', function($redirect_to, $request, $user) {
        if (in_array('administrator', $user->roles)) {
            return admin_url();
        }
        return home_url();
    }, 10, 3);
    ```

---

## 3. Filtres pour le contenu

### `the_content`
- **Description** : Filtre le contenu des articles avant affichage.
- **Utilisation** :
    ```php
    add_filter('the_content', function($content) {
        return $content . '<p>Ajouté automatiquement.</p>';
    });
    ```

### `excerpt_length`
- **Description** : Modifie la longueur de l’extrait.
- **Utilisation** :
    ```php
    add_filter('excerpt_length', function($length) {
        return 20;
    });
    ```

---

## 4. Filtres pour les requêtes et la base de données

### `query_vars`
- **Description** : Ajoute des variables de requête personnalisées.
- **Utilisation** :
    ```php
    add_filter('query_vars', function($vars) {
        $vars[] = 'custom_var';
        return $vars;
    });
    ```

### `posts_where`
- **Description** : Modifie la clause `WHERE` des requêtes SQL.
- **Utilisation** :
    ```php
    add_filter('posts_where', function($where, $query) {
        global $wpdb;
        if ($query->is_search()) {
            $where .= " AND {$wpdb->posts}.post_title LIKE '%custom%'";
        }
        return $where;
    }, 10, 2);
    ```

---

## 5. Filtres pour Gutenberg (FSE)

### `block_categories_all`
- **Description** : Modifie les catégories de blocs.
- **Utilisation** :
    ```php
    add_filter('block_categories_all', function($categories) {
        $categories[] = ['slug' => 'custom-category', 'title' => 'Custom Category'];
        return $categories;
    });
    ```

### `render_block`
- **Description** : Filtre le rendu HTML des blocs individuels.
- **Utilisation** :
    ```php
    add_filter('render_block', function($block_content, $block) {
        if ($block['blockName'] === 'core/paragraph') {
            return '<div class="custom-wrapper">' . $block_content . '</div>';
        }
        return $block_content;
    }, 10, 2);
    ```

---

## 6. Filtre pour la lecture de la Base de Données

Cette section contient les filtres appliqués aux informations lues depuis la base de données avant leur affichage sur une page ou un écran d’édition.

- **attachment_fields_to_edit** : Appliqué aux champs de formulaire à afficher lors de l’édition d’une pièce jointe. Appelé dans la fonction `get_attachment_fields_to_edit`. Arguments : un tableau de champs de formulaire, l’objet post.
- **attachment_icon** : Appliqué à l’icône d’une pièce jointe dans la fonction `get_attachment_icon`. Arguments : fichier d’icône sous forme d’étiquette HTML IMG, ID de la pièce jointe.
- **attachment_innerHTML** : Appliqué au titre utilisé pour une pièce jointe s’il n’y a pas d’icône, dans la fonction `get_attachment_innerHTML`. Arguments : HTML interne (par défaut le titre), ID de la pièce jointe.
- **author_edit_pre** : Appliqué à l’auteur de l’article avant affichage pour l’édition.
- **body_class** : Appliqué aux classes pour l’élément HTML `<body>`.
- **content_edit_pre** : Appliqué au contenu de l’article avant affichage pour l’édition.
- **content_filtered_edit_pre** : Appliqué au contenu filtré de l’article avant affichage pour l’édition.
- **excerpt_edit_pre** : Appliqué à l’extrait de l’article avant affichage pour l’édition.
- **date_edit_pre** : Appliqué à la date de l’article avant affichage pour l’édition.
- **date_gmt_edit_pre** : Appliqué à la date GMT de l’article avant affichage pour l’édition.
- **get_attached_file** : Appliqué aux informations de fichier attaché récupérées par la fonction `get_attached_file`. Arguments : informations sur le fichier, ID de la pièce jointe.
- **get_enclosed** : Appliqué à la liste des pièces jointes d’un article par la fonction `get_enclosed`.
- **get_pages** : Appliqué à la liste des pages retournées par la fonction `get_pages`. Arguments : liste des pages, liste des arguments passés à la fonction `get_pages`.
- **get_pung** : Appliqué à la liste des URLs pingées d’un article par la fonction `get_pung`.
- **get_the_archive_title** : Appliqué au titre de l’archive dans la fonction `get_the_archive_title`.
- **get_the_excerpt** : Appliqué à l’extrait de l’article dans la fonction `get_the_excerpt`.
- **get_the_guid** : Appliqué au GUID de l’article dans la fonction `get_the_guid`.
- **get_to_ping** : Appliqué à la liste des URLs à pinger pour un article par la fonction `get_to_ping`.
- **icon_dir** : Appliqué au répertoire des icônes du template dans plusieurs fonctions.
- **icon_dir_uri** : Appliqué à l’URI du répertoire des icônes du template dans plusieurs fonctions.
- **image_size_names_choose** : Appliqué à la liste des tailles d’images sélectionnables dans la médiathèque.
- **mime_type_edit_pre** : Appliqué au type MIME de l’article avant affichage pour l’édition.
- **modified_edit_pre** : Appliqué à la date de modification de l’article avant affichage pour l’édition.
- **modified_gmt_edit_pre** : Appliqué à la date GMT de modification de l’article avant affichage pour l’édition.
- **no_texturize_shortcodes** : Appliqué aux shortcodes enregistrés. Permet d’exempter certains shortcodes de la fonction automatique de texturisation.
- **parent_edit_pre** : Appliqué à l’ID du parent de l’article avant affichage pour l’édition.
- **password_edit_pre** : Appliqué au mot de passe de l’article avant affichage pour l’édition.
- **post_class** : Appliqué aux classes de l’élément HTML englobant un article. Appelé dans la fonction `get_post_class`.
- **pre_kses** : Appliqué aux contenus avant leur traitement par la fonction `kses`.
- **prepend_attachment** : Appliqué au HTML ajouté avant une pièce jointe par la fonction `prepend_attachment`.
- **protected_title_format** : Utilisé pour modifier le titre des articles protégés par mot de passe.
- **private_title_format** : Utilisé pour modifier le titre des articles privés.
- **sanitize_title** : Appliqué au titre d’un article par la fonction `sanitize_title` après suppression des balises HTML.
- **single_post_title** : Appliqué au titre de l’article lorsqu’il est utilisé pour créer un titre de page de blog.
- **status_edit_pre** : Appliqué au statut de l’article avant affichage pour l’édition.
- **the_content** : Appliqué au contenu de l’article avant affichage à l’écran.
- **the_content_rss** : Appliqué au contenu de l’article avant inclusion dans un flux RSS. (Obsolète)
- **the_content_feed** : Appliqué au contenu de l’article avant inclusion dans un flux RSS.
- **the_editor_content** : Appliqué au contenu de l’article avant affichage dans l’éditeur visuel.
- **the_excerpt** : Appliqué à l’extrait de l’article avant affichage à l’écran.
- **the_excerpt_rss** : Appliqué à l’extrait de l’article avant inclusion dans un flux RSS.
- **the_password_form** : Appliqué au formulaire de mot de passe des articles protégés.
- **the_tags** : Appliqué aux étiquettes de l’article avant affichage à l’écran.
- **the_title** : Appliqué au titre de l’article avant affichage à l’écran.
- **the_title_rss** : Appliqué au titre de l’article avant inclusion dans un flux RSS.
- **title_edit_pre** : Appliqué au titre de l’article avant affichage pour l’édition.
- **type_edit_pre** : Appliqué au type de l’article avant affichage pour l’édition.
- **wp_dropdown_pages** : Appliqué à la liste déroulante HTML des pages générée par la fonction `wp_dropdown_pages`.
- **wp_list_pages** : Appliqué à la liste HTML des pages générée par la fonction `wp_list_pages`.
- **wp_list_pages_excludes** : Appliqué à la liste des pages exclues (tableau des IDs) dans la fonction `wp_list_pages`.
- **wp_get_attachment_metadata** : Appliqué aux métadonnées des pièces jointes récupérées par la fonction `wp_get_attachment_metadata`.
- **wp_get_attachment_thumb_file** : Appliqué au fichier miniature récupéré par la fonction `wp_get_attachment_thumb_file`.
- **wp_get_attachment_thumb_url** : Appliqué à l’URL de la miniature récupérée par la fonction `wp_get_attachment_thumb_URL`.
- **wp_get_attachment_url** : Appliqué à l’URL de la pièce jointe récupérée par la fonction `wp_get_attachment_url`.
- **wp_mime_type_icon** : Appliqué à l’icône MIME calculée pour une pièce jointe dans la fonction `wp_mime_type_icon`.
- **wp_title** : Appliqué au titre de la page de blog avant envoi au navigateur dans la fonction `wp_title`.

--

## ## 6. Filtre pour Écritures dans la Base de Données

Cette section contient les filtres appliqués aux informations avant leur enregistrement dans la base de données.

- **add_ping** : Appliqué à la nouvelle valeur du champ `pinged` d’un article lorsqu’un ping est ajouté, avant de sauvegarder la nouvelle information dans la base de données.
- **attachment_fields_to_save** : Appliqué aux champs associés à une pièce jointe avant leur enregistrement dans la base de données. Appelé dans la fonction `media_upload_form_handler`. Arguments : tableau des attributs de l’article, tableau des champs de la pièce jointe, y compris les modifications soumises via le formulaire.
- **attachment_max_dims** : Appliqué aux dimensions maximales d’une image avant de réduire sa taille. Entrée (et valeur de retour) du filtre : soit `false` (si aucune dimension maximale n’a été spécifiée), soit une liste à deux éléments (largeur, hauteur).
- **category_save_pre** : Appliqué à la liste des catégories d’un article (séparées par des virgules) avant son enregistrement dans la base de données (aussi utilisé pour les pièces jointes).
- **comment_status_pre** : Appliqué au statut des commentaires d’un article avant son enregistrement dans la base de données (aussi utilisé pour les pièces jointes).
- **content_filtered_save_pre** : Appliqué au contenu filtré d’un article avant son enregistrement dans la base de données (aussi utilisé pour les pièces jointes).
- **content_save_pre** : Appliqué au contenu d’un article avant son enregistrement dans la base de données (aussi utilisé pour les pièces jointes).
- **excerpt_save_pre** : Appliqué à l’extrait d’un article avant son enregistrement dans la base de données (aussi utilisé pour les pièces jointes).
- **image_save_pre** *(obsolète)* : Utilisez `image_editor_save_pre` à la place.
- **jpeg_quality** *(obsolète)* : Utilisez `wp_editor_set_quality` ou `WP_Image_Editor::set_quality()` à la place.
- **name_save_pre** *(obsolète)* : Appliqué au nom d’un article avant son enregistrement dans la base de données (aussi utilisé pour les pièces jointes).
- **phone_content** : Appliqué au contenu d’un article soumis par email avant son enregistrement.
- **ping_status_pre** : Appliqué au statut des pings d’un article avant son enregistrement dans la base de données (aussi utilisé pour les pièces jointes).
- **post_mime_type_pre** : Appliqué au type MIME d’une pièce jointe avant son enregistrement dans la base de données.
- **status_save_pre** : Appliqué au statut d’un article avant son enregistrement dans la base de données.
- **thumbnail_filename** : Appliqué au nom du fichier pour la miniature lors du téléchargement d’une image.
- **title_save_pre** : Appliqué au titre d’un article avant son enregistrement dans la base de données (aussi utilisé pour les pièces jointes).
- **update_attached_file** : Appliqué aux informations de la pièce jointe avant leur enregistrement dans les métadonnées de l’article dans la fonction `update_attached_file`. Arguments : informations sur la pièce jointe, ID de la pièce jointe.
- **wp_create_thumbnail** *(obsolète)*.
- **wp_delete_file** : Appliqué au nom du fichier d’une pièce jointe juste avant sa suppression.
- **wp_generate_attachment_metadata** : Appliqué au tableau des métadonnées de la pièce jointe avant leur enregistrement dans la base de données.
- **wp_save_image_file** *(obsolète)* : Utilisez `wp_save_image_editor_file` à la place.
- **wp_thumbnail_creation_size_limit** : Appliqué à la taille maximale de la miniature lors du téléchargement d’une image. Arguments : taille maximale du fichier, ID de la pièce jointe, nom du fichier de la pièce jointe.
- **wp_thumbnail_max_side_length** : Appliqué à la longueur maximale d’un côté de la miniature lors du téléchargement d’une image. Arguments : taille maximale d’un côté de l’image, ID de la pièce jointe, nom du fichier de la pièce jointe.
- **wp_update_attachment_metadata** : Appliqué aux métadonnées de la pièce jointe juste avant leur enregistrement dans la fonction `wp_update_attachment_metadata`. Arguments : métadonnées, ID de la pièce jointe.
