
# Guide des paramètres `settings` dans theme.json

La propriété **`settings`** dans `theme.json` permet de configurer une large gamme de paramètres pour une installation WordPress. Cela couvre tout, des préréglages de couleur à l’activation des outils de typographie, en passant par la mise en page et bien d'autres fonctionnalités.

---

## **La propriété `settings`**

`settings` est une propriété de haut niveau dans `theme.json` qui contient plusieurs propriétés imbriquées. Certaines de ces propriétés imbriquées possèdent également leurs propres niveaux de sous-propriétés.

Voici un aperçu global de ces propriétés dans le contexte d’un fichier `theme.json` :

```json
{
  "version": 2,
  "settings": {
    "appearanceTools": false,
    "border": {},
    "color": {},
    "custom": {},
    "dimensions": {},
    "layout": {},
    "position": {},
    "shadow": {},
    "spacing": {},
    "typography": {},
    "useRootPaddingAwareAlignments": false,
    "blocks": {}
  }
}
```

---

## **Documentation des paramètres**

Utilisez les liens suivants pour explorer les paramètres spécifiques que vous pouvez configurer dans votre fichier `theme.json` :

### **1. appearanceTools**  
Un paramètre global qui active plusieurs autres fonctionnalités.

### **2. border**  
Contrôle la largeur, le style, la couleur et le rayon des bordures.

### **3. color**  
Permet d’enregistrer une palette de couleurs, des dégradés, des filtres duotone et de configurer les paramètres liés à la couleur.

### **4. custom**  
Un objet pour ajouter des paramètres personnalisés, qui sont ensuite restitués en tant que propriétés CSS personnalisées.

### **5. dimensions**  
Permet de configurer la hauteur minimale.

### **6. layout**  
Utilisé pour définir les propriétés de mise en page comme les largeurs de contenu et les largeurs étendues.

### **7. lightbox**  
Permet de configurer la fonctionnalité de lightbox pour les images.

### **8. position**  
Actuellement, permet de définir la prise en charge du positionnement "sticky".

### **9. shadow**  
Permet de configurer la prise en charge des ombres portées (box-shadow) et de définir des préréglages d’ombres personnalisées.

### **10. spacing**  
Utilisé pour configurer les paramètres liés à l’espacement, tels que les marges et les paddings.

### **11. typography**  
Utilisé pour configurer les paramètres liés à la typographie, définir des tailles de police personnalisées et enregistrer des familles de polices.

### **12. useRootPaddingAwareAlignments**  
Un paramètre booléen pour définir comment le padding de l’élément racine doit être pris en compte.

### **13. blocks**  
Un objet pour configurer les paramètres spécifiques à chaque bloc.

---

## **Ressources supplémentaires**

Le manuel des thèmes WordPress contient également une référence pour les paramètres disponibles en fonction du schéma `theme.json`. Cela vous permet de rester à jour avec les options les plus récentes et les bonnes pratiques.

---

## **Conclusion**

La propriété `settings` est un puissant outil pour personnaliser et optimiser votre thème WordPress. Grâce à ses nombreuses sous-propriétés, elle offre un contrôle granulaire sur divers aspects du design et des fonctionnalités de votre site.
