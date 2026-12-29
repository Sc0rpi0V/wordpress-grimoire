
# Guide de la propriété `styles` dans theme.json

La propriété **`styles`** dans `theme.json` vous permet de configurer des paramètres au niveau global, pour des éléments individuels et pour des blocs spécifiques. WordPress prend en charge un sous-ensemble standard de la spécification CSS, mais vous permet également d'ajouter du CSS personnalisé directement dans votre fichier `theme.json`.

---

## **La propriété `styles`**

`styles` est une propriété de haut niveau dans `theme.json` et possède plusieurs propriétés imbriquées que vous pouvez définir. Certaines de ces propriétés imbriquées ont plusieurs niveaux de sous-propriétés à leur tour.

Voici un aperçu global de ces propriétés dans le contexte d'un fichier `theme.json` :

```json
{
  "version": 2,
  "styles": {
    "elements": {},
    "blocks": {}
  }
}
```

### **Exemple complet de la propriété `styles`**

Voici un exemple de ce à quoi pourrait ressembler la propriété `styles` dans un fichier `theme.json` personnalisé. Cela vous donnera une idée de la structure, mais vous explorerez davantage cette configuration tout au long de cette section du manuel :

```json
{
  "version": 2,
  "styles": {
    "color": {
      "text": "#000000",
      "background": "#ffffff"
    },
    "elements": {
      "button": {
        "color": {
          "text": "#ffffff",
          "background": "#000000"
        }
      }
    },
    "blocks": {
      "core/code": {
        "color": {
          "text": "#ffffff",
          "background": "#000000"
        }
      }
    }
  }
}
```

---

## **Documentation des styles**

Utilisez les liens suivants pour explorer les différentes façons de configurer les styles via le fichier `theme.json` :

### **1. Applying Styles**  
Apprenez à appliquer des styles personnalisés à votre thème en utilisant la syntaxe JSON standard.

### **2. Using Presets**  
Découvrez comment utiliser les préréglages que vous avez configurés via la propriété `settings` dans vos styles.

### **3. Styles Reference**  
Un guide de référence pour les propriétés de style disponibles que vous pouvez utiliser dans `theme.json`.

---

## **Conclusion**

La propriété `styles` dans `theme.json` est un outil essentiel pour configurer et personnaliser l'apparence de votre thème. En l'utilisant correctement, vous permettez à vos utilisateurs de personnaliser leur expérience via l'interface d'édition des styles de WordPress, tout en maintenant une structure solide et cohérente.

