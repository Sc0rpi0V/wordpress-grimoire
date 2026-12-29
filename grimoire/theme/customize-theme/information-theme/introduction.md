
# Guide détaillé : `theme.json` dans WordPress

Le fichier `theme.json` est un élément clé pour configurer les **paramètres globaux**, les styles, et bien plus encore dans un thème WordPress. Ce fichier fonctionne aussi bien avec les thèmes classiques qu’avec les **block themes**. Lors de la création d’un **block theme**, il s’agit souvent du fichier le plus important du thème, servant de base à toutes les autres configurations.

---

## **Pourquoi utiliser `theme.json` ?**

Voici quelques exemples de ce que vous pouvez faire avec `theme.json` :

- **Activer des fonctionnalités de blocs** dans l’interface utilisateur, comme les contrôles de couleur, de typographie et d’espacement.
- **Configurer une palette de couleurs personnalisée**, des filtres de duotone et des dégradés d’arrière-plan.
- **Définir des caractéristiques typographiques** comme les familles de polices ou l’intégration de polices web.
- Ajouter des **propriétés CSS personnalisées**.
- Ajuster la conception globale à l’aide du système de styles intégré à WordPress.

Les paramètres et styles définis dans `theme.json` s’appliquent autant au **front-end** du site qu’aux éditeurs intégrés de WordPress. Par exemple, dans l’éditeur de site, chaque partie du design peut être modifiée via l’interface des styles, mais ces réglages reposent directement sur `theme.json`.

---

## **Structure du fichier `theme.json`**

Un fichier `theme.json` typique est structuré comme suit :

```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "settings": {},
  "styles": {},
  "customTemplates": {},
  "templateParts": {},
  "patterns": []
}
```

### **Propriétés principales**

Voici les propriétés principales que vous pouvez configurer dans `theme.json` :

1. **`version`** : Indique la version du schéma utilisé pour `theme.json`.  
2. **`$schema`** : Définit le schéma JSON pris en charge, utile pour les éditeurs modernes.  
3. **`settings`** : Configure les contrôles de blocs, les préréglages, etc.  
4. **`styles`** : Applique des styles comme les couleurs, tailles de polices, CSS personnalisés, etc.  
5. **`customTemplates`** : Métadonnées pour les modèles personnalisés du dossier `/templates`.  
6. **`templateParts`** : Métadonnées pour les parties de modèle définies dans `/parts`.  
7. **`patterns`** : Tableau de motifs enregistrés depuis le répertoire des motifs.  

---

## **Configurer les propriétés `theme.json`**

### **1. Ajouter une version**

La propriété **`version`** est essentielle. Elle correspond à la version de l’API utilisée. Par exemple :

```json
{
  "version": 2
}
```

**Note :** Si la version est omise, WordPress interprétera le fichier comme s’il utilisait la version 1 de l’API. Cela peut entraîner des problèmes de compatibilité.

### **2. Ajouter un schéma JSON**

Le schéma JSON, via la propriété `$schema`, est **optionnel** mais recommandé. Il permet aux éditeurs de code modernes de fournir des suggestions et des rapports d’erreurs en temps réel. Exemple :

```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2
}
```

---

## **Autres sections importantes**

### **1. Settings**

La propriété `settings` permet de :
- Activer/désactiver les contrôles de blocs.
- Configurer les préréglages comme les palettes de couleurs et les tailles de polices.

### **2. Styles**

Utilisez la propriété `styles` pour appliquer des styles globaux (couleurs, polices, espacement) à votre site ou à des blocs spécifiques.

### **3. Custom Templates**

Définissez des modèles personnalisés dans le dossier `/templates` et fournissez des métadonnées pour chaque modèle dans la section `customTemplates`.

### **4. Template Parts**

Créez des parties de modèle réutilisables dans le dossier `/parts` et configurez-les via la propriété `templateParts`.

### **5. Patterns**

Enregistrez des motifs (patterns) depuis le répertoire officiel dans votre thème en les listant sous la propriété `patterns`.

---

## **Prérequis pour travailler avec `theme.json`**

1. **Notions de base en JSON** : Bien qu’il ne soit pas nécessaire d’être expert, il est utile de connaître les bases de la syntaxe JSON.
2. **Compréhension des concepts CSS** : De nombreux paramètres de `theme.json` sont mappés à des propriétés CSS.

### **Ressources supplémentaires :**
- [MDN Web Docs : CSS](https://developer.mozilla.org/en-US/docs/Web/CSS)
- [MDN Web Docs : JSON](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/JSON)

---

## **Conclusion**

Le fichier `theme.json` agit comme un langage commun entre WordPress, votre thème, les plugins, et les utilisateurs. Grâce à un système standardisé, chaque composant travaille ensemble pour donner vie à un site. Vous devriez toujours viser à rester à jour avec la dernière version de l’API et utiliser les bonnes pratiques de développement.

### **Documentation recommandée :**
1. [Settings](#1-settings)
2. [Styles](#2-styles)
3. [Custom Templates](#3-custom-templates)
4. [Template Parts](#4-template-parts)
5. [Patterns](#5-patterns)
6. [Style Variations](#style-variations)
