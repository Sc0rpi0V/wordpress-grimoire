# 6. Le fichier theme.json en détail

Le fichier `theme.json` est au cœur des thèmes basés sur blocs sous WordPress. Il remplace une grande partie des personnalisations qui étaient auparavant codées en PHP ou CSS. Ce fichier est essentiel pour définir des réglages globaux et des styles pour votre thème.

## 6.1. Structure de base du fichier theme.json

Voici une structure simplifiée :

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
      "custom": false
    },
    "typography": {
      "fontSizes": [
        {
          "name": "Small",
          "slug": "small",
          "size": "14px"
        },
        {
          "name": "Large",
          "slug": "large",
          "size": "32px"
        }
      ],
      "customFontSize": false
    },
    "spacing": {
      "units": ["px", "em", "rem", "%"],
      "blockGap": "1.5rem"
    }
  },
  "styles": {
    "color": {
      "background": "#ffffff",
      "text": "#333333"
    },
    "typography": {
      "fontFamily": "Arial, sans-serif",
      "lineHeight": 1.8
    }
  }
}
```

## 6.2. Détails des sections importantes

### Settings
La section `settings` définit les options disponibles dans l'éditeur Gutenberg. Elle contrôle :
- La palette de couleurs
- Les tailles de police disponibles
- Les options de mise en page
- Les unités de mesure autorisées

### Styles
La section `styles` applique des styles globaux ou spécifiques à des blocs. Ces styles affectent à la fois l'éditeur et le rendu sur le front-end.

Exemple pour styliser un bloc particulier :

```json
{
  "styles": {
    "blocks": {
      "core/paragraph": {
        "color": {
          "text": "#555555"
        },
        "typography": {
          "fontSize": "18px",
          "lineHeight": 1.6
        }
      }
    }
  }
}
```

## 6.3. Utilisation avancée

### Ciblage de blocs spécifiques
Vous pouvez cibler des classes personnalisées ou ajouter des styles conditionnels pour certains blocs uniquement.

### Désactivation de fonctionnalités
Pour désactiver certaines fonctionnalités globales :

```json
{
  "settings": {
    "custom": false,
    "color": {
      "customGradient": false
    }
  }
}
```

### Configuration du responsive design
Pour déclarer des breakpoints et définir des mises en page responsives :

```json
{
  "settings": {
    "layout": {
      "contentSize": "800px",
      "wideSize": "1200px"
    }
  }
}
```

### Bonnes pratiques

- Organisez votre fichier `theme.json` de manière logique en groupant les paramètres connexes
- Commentez les sections importantes pour faciliter la maintenance
- Testez vos modifications dans l'éditeur ET sur le front-end
- Utilisez des valeurs relatives (rem, em) plutôt que des pixels quand c'est possible
- Pensez à la rétrocompatibilité en gardant la version du fichier à jour