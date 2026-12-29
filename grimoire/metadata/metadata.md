# API des Métadonnées de WordPress

## Vue d'ensemble

L'API des métadonnées est une méthode simple et standardisée pour récupérer et manipuler les métadonnées associées aux différents types d'objets WordPress. 

### Caractéristiques principales :
- Les métadonnées sont représentées sous forme de **paires clé-valeur** simples.
- Un objet peut contenir plusieurs métadonnées ayant la même clé, mais des valeurs différentes.

### Types d'objets supportés :
Les métadonnées peuvent être associées aux commentaires, aux articles, aux pages, aux utilisateurs et à d'autres objets personnalisés.

---

## Références des fonctions

### Ajouter ou supprimer des métadonnées :
- **`add_metadata()`** : Ajoute une métadonnée à un objet spécifique.
- **`delete_metadata()`** : Supprime une métadonnée d'un objet spécifique.

### Récupérer ou mettre à jour des métadonnées :
- **`get_metadata()`** : Récupère la valeur d'une métadonnée pour un objet donné.
- **`update_metadata()`** : Met à jour une métadonnée pour un objet donné. Si la clé n'existe pas, elle est ajoutée.

---

## Exigences au niveau de la base de données

### Table dédiée
L'API des métadonnées suppose qu'une table MySQL dédiée existe pour le type de métadonnées (**`$meta_type`**) que vous spécifiez. Certains types de métadonnées personnalisés ne sont pas accompagnés de tables préinstallées dans WordPress. Dans ces cas, vous devez créer manuellement ces tables.

### Tables de métadonnées par défaut
Avec un préfixe de base de données standard comme `wp_`, WordPress inclut les tables suivantes pour stocker les métadonnées :

| **Nom de la table**     | **Description**                                  |
|-------------------------|------------------------------------------------|
| `wp_commentmeta`        | Métadonnées spécifiques aux commentaires.       |
| `wp_postmeta`           | Métadonnées pour les articles, pages et autres types de publication. |
| `wp_usermeta`           | Métadonnées spécifiques aux utilisateurs.       |

---

## Structure d'une table de métadonnées

### Pour les types de métadonnées personnalisés
Si vous devez stocker des métadonnées pour un type d'objet non inclus dans les tables par défaut, vous devez créer une nouvelle table avec les colonnes suivantes :

1. **`meta_id`** :
   - Type : `BIGINT(20)`
   - Contraintes : `unsigned`, `auto_increment`, `not null`, `primary key`.
   - Description : Identifiant unique pour chaque ligne.

2. **`object_id`** :
   - Type : `BIGINT(20)`
   - Contraintes : `unsigned`, `not null`.
   - Description : Identifiant de l'objet associé à la métadonnée.  
     ⚠️ Remplacez **`object`** par le nom singulier de votre type d'objet.  
     Exemple : Cette colonne pourrait être nommée `post_id` pour les articles ou `term_id` pour les termes.  
     **Remarque importante** : Bien que cette colonne agisse comme une clé étrangère, elle ne doit pas être définie comme telle.

3. **`meta_key`** :
   - Type : `VARCHAR(255)`
   - Description : La clé de la métadonnée (le nom ou identifiant de la métadonnée).

4. **`meta_value`** :
   - Type : `LONGTEXT`
   - Description : La valeur associée à la clé de métadonnée. Ce champ peut stocker des données textuelles longues ou des données sérialisées.

### Exemple SQL pour créer une table personnalisée :
```sql
CREATE TABLE wp_custommeta (
    meta_id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    object_id BIGINT(20) UNSIGNED NOT NULL,
    meta_key VARCHAR(255) DEFAULT NULL,
    meta_value LONGTEXT DEFAULT NULL,
    PRIMARY KEY (meta_id),
    KEY object_id (object_id),
    KEY meta_key (meta_key(191))
);
```

# Bonnes Pratiques

## Clé de métadonnée (`meta_key`)
- Choisissez des noms de clés uniques pour éviter les conflits avec d'autres plugins ou thèmes.
- Utilisez des préfixes personnalisés pour vos clés, par exemple : `myplugin_custom_field`.

## Sérialisation des données
- Si vous devez stocker des données complexes (par exemple, des tableaux ou des objets), utilisez la sérialisation PHP pour convertir vos données en texte avant de les enregistrer dans le champ `meta_value`.

## Performance des requêtes
- Ajoutez des index appropriés sur les colonnes `meta_key` et `object_id` pour améliorer les performances des requêtes.

---

## Exemple d'utilisation de l'API des métadonnées

### Ajouter une métadonnée :
```php
add_metadata('post', 123, 'custom_field', 'Valeur personnalisée');
```

### Récupérer une métadonnée :
```php
$value = get_metadata('post', 123, 'custom_field', true);
```

### Mettre à jour une métadonnée :
```php
update_metadata('post', 123, 'custom_field', 'Nouvelle valeur');
```

### Supprimer une métadonnée :
```php
delete_metadata('post', 123, 'custom_field');
```
