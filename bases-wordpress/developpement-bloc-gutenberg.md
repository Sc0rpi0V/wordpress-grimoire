# 7. Développement avancé de blocs Gutenberg

Créer un bloc personnalisé peut transformer vos thèmes ou plugins pour offrir une expérience utilisateur unique. Passons à des concepts plus avancés.

## 7.1. Étapes pour créer un bloc personnalisé

### 1. Création avec @wordpress/create-block

Utilisez l'outil officiel pour configurer un environnement de bloc moderne :

```bash
npx @wordpress/create-block mon-bloc
```

Cela génère les fichiers nécessaires :
- `block.json`
- `edit.js`
- `style.css`
- Structure complète du projet

### 2. Configuration du block.json

Le fichier `block.json` définit les métadonnées de votre bloc :

```json
{
  "apiVersion": 2,
  "name": "monnamespace/mon-bloc",
  "title": "Mon Bloc",
  "description": "Un exemple de bloc personnalisé.",
  "category": "text",
  "icon": "smiley",
  "attributes": {
    "contenu": {
      "type": "string",
      "default": "Contenu par défaut"
    }
  },
  "supports": {
    "html": false
  },
  "textdomain": "mon-bloc",
  "editorScript": "file:./build/index.js",
  "editorStyle": "file:./editor.css",
  "style": "file:./style.css"
}
```

### 3. Développement du composant d'édition (edit.js)

Ce fichier gère l'interface dans l'éditeur Gutenberg :

```javascript
import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';

const Edit = (props) => {
  const blockProps = useBlockProps();
  
  return (
    <div { ...blockProps }>
      <textarea
        value={props.attributes.contenu}
        onChange={(e) => props.setAttributes({ contenu: e.target.value })}
      />
    </div>
  );
};

export default Edit;
```

### 4. Configuration du rendu frontend (save.js)

Gestion de l'affichage côté client :

```javascript
import { useBlockProps } from '@wordpress/block-editor';

const Save = (props) => {
  const blockProps = useBlockProps.save();
  
  return (
    <div { ...blockProps }>
      {props.attributes.contenu}
    </div>
  );
};

export default Save;
```

### 5. Compilation des assets

Pour générer les fichiers de production :
- Exécutez `npm run build` pour compiler les fichiers JS/CSS
- Les fichiers seront générés dans le dossier `build`

## 7.2. Interactions dynamiques avec des blocs serveur

Pour les blocs nécessitant des données dynamiques, utilisez le rendu côté serveur.

### Exemple de bloc dynamique

Créez un fichier `mon-bloc.php` :

```php
function mon_bloc_rendu($attributes) {
    $contenu = $attributes['contenu'] ?? 'Contenu par défaut';
    
    return '<div class="mon-bloc">' . 
        esc_html($contenu) . 
    '</div>';
}

register_block_type('monnamespace/mon-bloc', array(
    'render_callback' => 'mon_bloc_rendu',
));
```

### Bonnes pratiques pour les blocs dynamiques

1. Sécurité
   - Toujours échapper les données avec `esc_html()`, `esc_attr()`, etc.
   - Valider les attributs avant utilisation
   - Utiliser les nonces pour les requêtes AJAX

2. Performance
   - Mettre en cache les requêtes coûteuses
   - Éviter les requêtes inutiles
   - Optimiser le chargement des assets

3. Maintenance
   - Documenter le code
   - Utiliser des constantes pour les valeurs réutilisables
   - Suivre les standards de codage WordPress

### Débogage des blocs

- Utiliser `console.log()` dans le JavaScript
- Activer WP_DEBUG dans wp-config.php
- Utiliser les outils de développement du navigateur
- Vérifier les erreurs dans la console JavaScript