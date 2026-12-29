# Création de Styles Personnalisés pour les Blocs Gutenberg avec Full Site Editing (FSE)

## Introduction

Les styles de bloc permettent de personnaliser l'apparence d'un bloc Gutenberg directement depuis l'éditeur de contenu de WordPress. Avec l'implémentation de **Full Site Editing (FSE)**, il est désormais plus facile d'ajouter et de gérer des styles pour les blocs, ce qui offre plus de flexibilité aux développeurs et aux utilisateurs.

Dans ce guide, nous allons vous expliquer comment créer et enregistrer des styles personnalisés pour un ou plusieurs blocs dans l'éditeur Gutenberg de WordPress en utilisant le hook `register_block_style`.

---

## 1. Préparer votre environnement

Avant de commencer, assurez-vous que vous êtes dans un environnement de développement WordPress et que vous avez les droits nécessaires pour ajouter des fonctionnalités à votre thème ou à votre plugin.

- **Thème enfant** ou **plugin personnalisé** est recommandé pour éviter de perdre les modifications lors des mises à jour du thème ou du plugin parent.

---

## 2. Structure du code

Pour ajouter un style personnalisé à un bloc Gutenberg, nous devons utiliser la fonction `register_block_style`. Ce processus implique les étapes suivantes :

### Exemple complet pour un bloc `core/group` avec un style personnalisé

```php
<?php

add_action('init', function () {
    // Définir les blocs auxquels ce style sera appliqué
    $blocks = ['core/group'];

    foreach ($blocks as $block) {
        register_block_style($block, [
            'name' => 'custom-style',  // Nom unique pour ce style
            'label' => __('Custom Style', 'domain'),  // Libellé affiché dans l'éditeur WordPress

            // Définir les styles CSS associés à ce bloc
            'inline_style' => '
                .wp-block-group.is-style-custom-style {
                    background-color: #f0f0f0;
                    padding: 20px;
                    border-radius: 1rem;
                }
                .wp-block-group.is-style-custom-style h2 {
                    font-size: 2rem;
                    color: #333;
                }
            ',
        ]);
    }
});
```

### Explication des éléments :

1. **`add_action('init', function() {...})`** : Cette fonction est utilisée pour enregistrer un style dès que WordPress initialise les hooks. C’est là que nous allons enregistrer notre style de bloc.
   
2. **`register_block_style($block, $args)`** :
   - `$block` : Le bloc auquel vous souhaitez ajouter un style personnalisé. Dans cet exemple, nous appliquons le style au bloc `core/group`.
   - `$args` : Un tableau contenant les paramètres nécessaires pour définir le style :
     - `'name'` : Un identifiant unique pour ce style. Il est utilisé pour appliquer ce style au bloc dans l'éditeur.
     - `'label'` : Le texte qui sera affiché dans l'interface utilisateur de Gutenberg pour identifier le style.
     - `'inline_style'` : Le code CSS appliqué spécifiquement à ce style pour personnaliser l'apparence du bloc.

---

## 3. Ajouter des styles CSS

L'un des aspects clés du processus de création de styles est de comprendre comment appliquer des règles CSS spécifiques à un bloc.

### Exemple de style CSS personnalisé

```css
.wp-block-group.is-style-custom-style {
    background-color: #f0f0f0;
    padding: 20px;
    border-radius: 1rem;
}

.wp-block-group.is-style-custom-style h2 {
    font-size: 2rem;
    color: #333;
}
```

- **Sélecteurs CSS** : Les styles sont appliqués à la classe `.wp-block-group.is-style-custom-style`, ce qui garantit que seuls les blocs ayant ce style particulier seront affectés.
- **`h2`** : L'exemple applique également un style spécifique aux éléments `h2` à l'intérieur du bloc.

---

## 4. Applications pratiques

Les styles peuvent être appliqués à une variété de blocs Gutenberg. Vous pouvez personnaliser n'importe quel bloc en utilisant la fonction `register_block_style`. Voici quelques exemples courants de blocs avec des styles personnalisés :

### Exemple pour le bloc `core/group` avec une disposition de type Quinconx

```php
add_action('init', function () {
    $blocks = ['core/group'];

    foreach ($blocks as $block) {
        register_block_style($block, [
            'name' => 'quinconx',
            'label' => __('Quinconx', 'domain'),
            'inline_style' => '
                .wp-block-group.is-style-quinconx {
                    display: grid;
                    grid-template-columns: 370fr 20fr 108fr 124fr !important;
                    grid-template-rows: 52fr 108fr 20fr 204fr 110fr;
                }
                .wp-block-group.is-style-quinconx figure {
                    width: 100%;
                    height: auto;
                    overflow: hidden;
                    border-radius: 1rem;
                }
                .wp-block-group.is-style-quinconx figure:nth-child(1) {
                    grid-column: 1 / span 1;
                    grid-row: 1 / span 4;
                }
                .wp-block-group.is-style-quinconx figure:nth-child(2) {
                    grid-column: 3 / span 1;
                    grid-row: 2 / span 1;
                }
                .wp-block-group.is-style-quinconx figure:nth-child(3) {
                    grid-column: 3 / span 2;
                    grid-row: 4 / span 2;
                }
                .is-style-quinconx img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }
            ',
        ]);
    }
});
```

---

## 5. Personnalisation dynamique avec des SVGs ou des images

Vous pouvez également personnaliser les styles de bloc avec des images de fond, des icônes ou des SVGs.

### Exemple avec un SVG comme image de fond

```php
add_action('init', function () {
    $blocks = ['core/group'];

    foreach ($blocks as $block) {
        register_block_style($block, [
            'name' => 'svg-paragraph',
            'label' => __('Svg Left On Paragraph', 'domain'),
            'inline_style' => '
                .wp-block-group.is-style-svg-paragraph {
                    padding-left: 10rem !important;
                    padding-right: 10rem !important;
                    margin-bottom: 10rem !important;
                    margin-top: 10rem !important;
                    border-radius: 1rem;
                }

                .wp-block-group.is-style-svg-paragraph:before {
                    content: "";
                    position: absolute;
                    bottom: 0;
                    left: -40px;
                    width: 8rem;
                    height: 8rem;
                    background-image: url("data:image/svg+xml,%3Csvg width='129' height='134' viewBox='0 0 129 134' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg opacity='0.3'%3E%3Cpath d='M60.8031 3.35132C57.3385 -2.18909 48.908 -0.531909 47.7674 5.91241L41.5819 41.3436C41.4043 42.4303 42.334 43.3921 43.416 43.2419C55.998 41.388 67.3485 38.5213 77.7696 34.5665C78.7261 34.2139 79.0798 33.0516 78.5526 32.1914L60.8031 3.35132Z' fill='white'/%3E%3Cpath d='M42.0666 93.543C39.2236 93....
            ',
        ]);
    }
});
```

---

## Conclusion

Avec la puissance de Full Site Editing (FSE) dans WordPress, personnaliser l'apparence des blocs Gutenberg est devenu simple et direct. En utilisant la fonction `register_block_style`, vous pouvez facilement ajouter des styles personnalisés à vos blocs Gutenberg et ainsi offrir plus de flexibilité à l'éditeur de contenu.

N'oubliez pas de toujours tester vos styles dans l'éditeur pour garantir que le rendu est correct. Pour des modifications plus complexes, vous pouvez également explorer l'utilisation de JavaScript pour interagir dynamiquement avec les styles.

