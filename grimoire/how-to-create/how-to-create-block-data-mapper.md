# Documentation : Création d'un Mapper de Données pour les Blocs Gutenberg dans WordPress FSE

## Introduction

Dans le cadre de l'intégration de blocs personnalisés dans WordPress avec Gutenberg et Full Site Editing (FSE), il est possible de créer un **block data mapper** pour manipuler et formater les données des blocs avant leur rendu. Ce mapper peut être enrichi avec des **décorateurs** afin de modifier ou styliser le rendu des blocs selon les besoins du projet.

Ce document fournit une explication détaillée sur la manière de créer un **block data mapper**, en expliquant les propriétés à utiliser et les possibilités offertes pour appliquer des décorateurs à ces blocs.

## Structure de base d'un Block Data Mapper

Un **block data mapper** est une fonction qui transforme et rend le contenu d'un bloc en utilisant une structure de composants et de décorateurs. Il est exécuté via un hook, tel que `render_block_{bloc}`, et contient généralement les étapes suivantes :

1. **Récupération du contenu du bloc** : Utilisation des éléments HTML du contenu du bloc.
2. **Application des décorateurs** : Décorateurs qui ajoutent des classes CSS, modifient le style, ou ajustent d'autres attributs.
3. **Retour du rendu du composant** : Génération du HTML final du bloc.

### Exemple de structure de mapper

```php
add_action('render_block_core/post-title', 'domain_post_title_render', 10, 3);

function domain_post_title_render(string $blockContent, array $block): string {
    $component = new HeadingComponent();
    $innerHtml = new InnerHtml();
    $htmlContent = $innerHtml->getInnerHtml($blockContent);

    if (!empty($block['attrs']['level'])) {
        $component->setLevel($block['attrs']['level']);
        $component->addDecorator(new TextFontSizeDecorator('h' . $block['attrs']['level']));
    }

    $component->addClass('wp-block-post-title');

    if (is_singular()) {
        $component->addDecorator(new AlignDecorator('default'));
    }

    $component->addDecorator(new OverrideGutenbergDecorator($block));
    $component->addChild($htmlContent);

    return $component->getMarkup();
}
```

### Étapes du processus de création d'un Mapper

#### 1. Créer un composant de base
Le composant de base (par exemple `HeadingComponent`, `LinkComponent`, etc.) représente le bloc dans l'interface. Le composant peut être configuré en fonction des attributs du bloc (niveau du titre, alignement, couleur, etc.).

#### 2. Extraire le contenu du bloc
Utiliser `InnerHtml` pour obtenir le contenu HTML du bloc, ce qui permet de manipuler et insérer ce contenu dans le composant.

```php
$innerHtml = new InnerHtml();
$htmlContent = $innerHtml->getInnerHtml($blockContent);
```

#### 3. Ajouter des décorateurs
Les décorateurs permettent de personnaliser le style ou d'ajouter des attributs HTML aux éléments de bloc. Vous pouvez appliquer plusieurs décorateurs pour gérer la couleur du texte, la taille de la police, l'alignement, les marges, etc.

```php
$component->addDecorator(new TextFontSizeDecorator('h' . $block['attrs']['level']));
$component->addDecorator(new TextColorDecorator('secondary-500'));
```

#### 4. Ajouter des enfants au composant
Les enfants peuvent être des éléments HTML qui sont ajoutés à votre composant (par exemple le contenu du bloc, des icônes, ou d'autres composants).

```php
$component->addChild($htmlContent);
```

#### 5. Retourner le rendu final
La méthode `getMarkup()` génère le HTML final à afficher dans l'éditeur ou sur le front-end du site.

```php
return $component->getMarkup();
```

## Décorateurs Disponibles

Les décorateurs sont utilisés pour modifier les propriétés du bloc comme les classes CSS, les couleurs, les alignements, etc. Voici une liste de décorateurs courants que vous pouvez utiliser :

### 1. **TextColorDecorator**
Applique une couleur de texte spécifique au bloc.
```php
$component->addDecorator(new TextColorDecorator('secondary-500'));
```

### 2. **TextFontSizeDecorator**
Change la taille de la police du bloc.
```php
$component->addDecorator(new TextFontSizeDecorator('h1'));
```

### 3. **AlignDecorator**
Définit l'alignement du bloc (gauche, centre, droite).
```php
$component->addDecorator(new AlignDecorator('center'));
```

### 4. **BlockGapDecorator**
Ajoute un espacement entre les blocs.
```php
$component->addDecorator(new BlockGapDecorator('xl'));
```

### 5. **PaddingTopDecorator**
Ajoute une marge en haut du bloc.
```php
$component->addDecorator(new PaddingTopDecorator('2xl'));
```

### 6. **OverrideGutenbergDecorator**
Permet de personnaliser un bloc Gutenberg en fonction de ses attributs.
```php
$component->addDecorator(new OverrideGutenbergDecorator($block));
```

## Exemples Pratiques

### Exemple 1 : Mapper pour un titre de poste

```php
add_action('render_block_core/post-title', 'domain_post_title_render', 10, 3);

function domain_post_title_render(string $blockContent, array $block): string {
    $component = new HeadingComponent();
    $innerHtml = new InnerHtml();
    $htmlContent = $innerHtml->getInnerHtml($blockContent);

    if (!empty($block['attrs']['level'])) {
        $component->setLevel($block['attrs']['level']);
        $component->addDecorator(new TextFontSizeDecorator('h' . $block['attrs']['level']));
    }

    $component->addClass('wp-block-post-title');
    $component->addDecorator(new AlignDecorator('center'));
    $component->addDecorator(new OverrideGutenbergDecorator($block));
    $component->addChild($htmlContent);

    return $component->getMarkup();
}
```

### Exemple 2 : Mapper pour une pagination

```php
add_action('render_block_core/query-pagination-next', 'domain_query_pagination_next_render', 10, 3);

function domain_query_pagination_next_render(string $blockContent, array $block): string {
    $component = new LinkComponent();
    $innerHtml = new InnerHtml();
    $linkElement = $innerHtml->getElement($blockContent, 'a');

    if ($linkElement !== null) {
        $link = $linkElement->getAttribute('href');
        if (!empty($link)) {
            $component->setHref($link);
        }
    }

    $component->addClass('wp-block-query-pagination-next');
    $component->addDecorator(new TextColorDecorator('secondary-500'));
    $component->addDecorator(new IconDecorator());
    $component->addAttribute('aria-label', 'Page suivante');

    $spanComponent = new TokenComponent();
    $spanComponent->setTagName('span');
    $spanComponent->addClass('sr-only');
    $spanComponent->addChild('Page suivante');

    $component->addChild($spanComponent->getMarkup());

    return $component->getMarkup();
}
```

## Conclusion

La création d'un **block data mapper** pour Gutenberg vous permet de manipuler le contenu des blocs et d'appliquer des styles personnalisés via des décorateurs. En utilisant les composants et décorateurs fournis, vous pouvez facilement adapter les blocs à vos besoins, en ajoutant des fonctionnalités comme l'alignement, les couleurs, et bien plus encore.

Cela permet de créer des interfaces cohérentes et personnalisées dans WordPress en utilisant Gutenberg et le Full Site Editing.
