# 12. Stratégies avancées pour le Full Site Editing (FSE)

## 12.1. Éditeur global et modèles personnalisés

L'éditeur global (Site Editor) permet de gérer l'ensemble des modèles directement depuis l'interface WordPress.

### Création de modèles personnalisés

Structure des dossiers :
```
theme/
  ├── templates/
  │   ├── index.html
  │   ├── single.html
  │   ├── archive.html
  │   └── about.html
  └── parts/
      ├── header.html
      └── footer.html
```

Exemple de modèle personnalisé (`about.html`) :

```html
<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"className":"page-content"} -->
<div class="wp-block-group page-content">
    <!-- wp:heading {"level":1} -->
    <h1>À propos de nous</h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p>Ceci est un modèle personnalisé pour la page À propos.</p>
    <!-- /wp:paragraph -->

    <!-- wp:columns -->
    <div class="wp-block-columns">
        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:image {"id":123,"sizeSlug":"large"} -->
            <figure class="wp-block-image size-large">
                <img src="image.jpg" alt="Notre équipe"/>
            </figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->
```

## 12.2. Réutilisation des parties de modèles

### Structure des parties réutilisables

Exemple de header (`parts/header.html`) :

```html
<!-- wp:group {"className":"site-header"} -->
<div class="wp-block-group site-header">
    <!-- wp:site-title /-->
    
    <!-- wp:navigation {"orientation":"horizontal"} -->
    <nav class="wp-block-navigation">
        <!-- wp:navigation-link {"label":"Accueil","url":"/"} /-->
        <!-- wp:navigation-link {"label":"À propos","url":"/about"} /-->
        <!-- wp:navigation-link {"label":"Contact","url":"/contact"} /-->
    </nav>
    <!-- /wp:navigation -->
    
    <!-- wp:social-links -->
    <ul class="wp-block-social-links">
        <!-- wp:social-link {"url":"#","service":"facebook"} /-->
        <!-- wp:social-link {"url":"#","service":"twitter"} /-->
    </ul>
    <!-- /wp:social-links -->
</div>
<!-- /wp:group -->
```

### Utilisation des parties

Pour inclure une partie dans un modèle :

```html
<!-- wp:template-part {
    "slug": "header",
    "theme": "mon-theme",
    "area": "header"
} /-->
```

## 12.3. Styles avancés avec theme.json

### Configuration de base

```json
{
  "version": 2,
  "settings": {
    "color": {
      "palette": [
        {
          "name": "Primary",
          "slug": "primary",
          "color": "#0073aa"
        },
        {
          "name": "Secondary",
          "slug": "secondary",
          "color": "#005177"
        }
      ],
      "gradients": [
        {
          "name": "Purple to blue",
          "slug": "purple-to-blue",
          "gradient": "linear-gradient(180deg, #a855f7 0%, #3b82f6 100%)"
        }
      ]
    },
    "typography": {
      "fontSizes": [
        {
          "name": "Small",
          "slug": "small",
          "size": "14px"
        },
        {
          "name": "Regular",
          "slug": "regular",
          "size": "16px"
        },
        {
          "name": "Large",
          "slug": "large",
          "size": "24px"
        }
      ]
    }
  },
  "styles": {
    "blocks": {
      "core/heading": {
        "typography": {
          "fontSize": "36px",
          "fontWeight": "700",
          "lineHeight": "1.4"
        },
        "color": {
          "text": "var(--wp--preset--color--primary)"
        }
      },
      "core/paragraph": {
        "typography": {
          "fontSize": "var(--wp--preset--font-size--regular)",
          "lineHeight": "1.8"
        },
        "spacing": {
          "margin": {
            "bottom": "1.5rem"
          }
        }
      }
    },
    "elements": {
      "link": {
        "color": {
          "text": "var(--wp--preset--color--primary)"
        },
        ":hover": {
          "color": {
            "text": "var(--wp--preset--color--secondary)"
          }
        }
      }
    }
  }
}
```

### Bonnes pratiques FSE

1. **Organisation des modèles**
   - Créer une hiérarchie claire
   - Réutiliser les composants communs
   - Maintenir une cohérence dans le nommage

2. **Optimisation des performances**
   - Limiter le nombre de blocs imbriqués
   - Utiliser des images optimisées
   - Éviter les styles en ligne excessifs

3. **Maintenance**
   - Documenter les modèles personnalisés
   - Versionner les modifications
   - Tester sur différents contenus

4. **Accessibilité**
   - Respecter la hiérarchie des titres
   - Inclure des textes alternatifs
   - Maintenir un contraste suffisant