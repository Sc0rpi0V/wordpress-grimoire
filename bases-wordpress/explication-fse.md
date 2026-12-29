# Full Site Editing (FSE) et Gutenberg

Le Full Site Editing (FSE) marque une révolution dans WordPress en permettant aux utilisateurs de concevoir l'intégralité d'un site directement à partir de blocs, sans écrire une seule ligne de code. Il s’appuie sur l’éditeur Gutenberg, introduit dans WordPress 5.0, et se base sur des thèmes construits spécifiquement pour cette nouvelle approche.

---

## 4.1. Concepts de base du FSE

### Gutenberg Editor
- **Basé sur React** : Gutenberg utilise React pour offrir une interface moderne et réactive.
- **Création par glisser-déposer** : Les utilisateurs peuvent créer des contenus complexes en combinant des blocs préconçus.

### Blocs réutilisables
- Les blocs peuvent être enregistrés comme réutilisables et intégrés partout sur le site.
- Cela améliore la cohérence et réduit le temps nécessaire à la mise à jour de contenu.

### Thèmes basés sur blocs
- Contrairement aux thèmes classiques, les thèmes FSE reposent sur des fichiers JSON et des templates construits avec des blocs HTML.
- Ces thèmes permettent une personnalisation avancée directement dans l’éditeur.

---

## 4.2. Fichiers importants d’un thème FSE

### **`theme.json`**
- Ce fichier est le cœur des thèmes FSE.
- Il définit les styles globaux (couleurs, typographies, marges, etc.) et les réglages personnalisés.

### **Répertoires clés**
1. **`/templates/`** :
   - Contient les modèles de pages (par exemple : `index.html`, `single.html`, `page.html`).
   - Ces fichiers définissent la structure globale des pages.

2. **`/parts/`** :
   - Contient les parties réutilisables du thème, comme l’en-tête (`header.html`) ou le pied de page (`footer.html`).

---

## 4.3. Créer et personnaliser un thème FSE

### Exemple de fichier `theme.json` minimal :

```json
{
    "version": 2,
    "settings": {
        "color": {
            "palette": [
                { "name": "Primary", "slug": "primary", "color": "#0073aa" },
                { "name": "Secondary", "slug": "secondary", "color": "#005177" }
            ]
        }
    }
}
```

### Ajouter des fichiers HTML
- Placez les fichiers HTML dans les répertoires `/templates` et `/parts`.
- Exemple :
  - `/templates/index.html` : Définit la structure de la page d’accueil.
  - `/parts/header.html` : Contient l’en-tête du site.

### Activer le support des blocs dans `functions.php`
Pour activer les fonctionnalités FSE dans un thème :

```php
add_theme_support('block-templates');
```

---

## 4.4. Créer des blocs personnalisés

Pour enrichir l’expérience FSE, vous pouvez créer vos propres blocs personnalisés. WordPress fournit un outil officiel pour cela :

### Générer un nouveau bloc avec `@wordpress/create-block`

Utilisez la commande suivante pour créer un environnement complet de développement :

```bash
npx @wordpress/create-block mon-bloc
```

Cela génère automatiquement un plugin contenant tout le nécessaire pour un bloc WordPress moderne.

### Structure typique d’un bloc
- **`block.json`** : Contient les métadonnées du bloc (nom, description, catégorie, etc.).
- **`edit.js`** : Définit l’interface de l’éditeur.
- **`save.js`** : Décrit comment le bloc sera rendu sur le front-end.

### Exemple de `block.json` :

```json
{
    "apiVersion": 2,
    "name": "mon-plugin/mon-bloc",
    "title": "Mon Bloc",
    "category": "widgets",
    "icon": "smiley",
    "description": "Un bloc personnalisé simple.",
    "attributes": {
        "contenu": {
            "type": "string",
            "source": "html",
            "selector": "p"
        }
    },
    "supports": {
        "html": false
    }
}
```

Une fois développé, le bloc peut être ajouté à l’éditeur Gutenberg et utilisé comme n’importe quel autre bloc.
