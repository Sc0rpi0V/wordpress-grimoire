# Documentation : Création et Modification des Décorateurs pour Gutenberg Blocks (FSE)

Cette documentation explique comment créer un décorateur personnalisé pour les blocs Gutenberg dans un projet utilisant le Full Site Editing (FSE). Les décorateurs sont utilisés pour ajouter des classes CSS dynamiques en fonction des propriétés des blocs et de leurs styles.

## 1. Structure d'un décorateur

Un décorateur implémente l'interface `StyleDecorator` qui définit la méthode `getClassName()`. Cette méthode retourne une chaîne de caractères contenant les classes CSS nécessaires pour appliquer un style particulier au bloc Gutenberg.

### Exemple de structure de base d'un décorateur :

```php
namespace Sc0rpi0V\Decorators;

class NomDuDecorateur implements StyleDecorator
{
    // Déclarations des propriétés, généralement des objets de décorateurs internes
    private ProprieteDecorator $decorator;

    // Le constructeur initialise les propriétés
    public function __construct($param)
    {
        $this->decorator = new ProprieteDecorator($param);
    }

    // La méthode qui retourne les classes CSS générées
    public function getClassName(): string
    {
        $classNames = [];
        
        // Appel des décorateurs internes et ajout des classes CSS
        $classNames[] = $this->decorator->getClassName();
        
        return implode(' ', $classNames);
    }
}
```

## 2. Propriétés Disponibles dans un Décorateur

Les décorateurs peuvent gérer différentes propriétés telles que les espacements, les typographies, les couleurs, les bordures, et plus encore. Voici les principales propriétés que vous pouvez utiliser dans vos décorateurs :

### 2.1 Espacements

Les propriétés d'espacement définissent les marges et les paddings autour des éléments. Vous pouvez les utiliser comme suit :

- **Block Gap** : Espacement entre les éléments de blocs.
- **Margin** : Marge autour du bloc dans toutes les directions (`top`, `bottom`, `left`, `right`).
- **Padding** : Padding (espacement interne) autour du contenu du bloc.

#### Exemple de décoration des espacements :

```php
$classNames[] = $this->blockGapDecorator->getClassName();
$classNames[] = $this->marginTopDecorator->getClassName();
$classNames[] = $this->paddingLeftDecorator->getClassName();
```

### 2.2 Typographie

Les propriétés de typographie gèrent les aspects de la police, tels que la taille de la police, le poids de la police, et l'alignement du texte. Voici quelques propriétés courantes :

- **Font Size** : Taille de la police.
- **Font Weight** : Poids de la police.
- **Text Align** : Alignement du texte (par exemple, `left`, `center`, `right`).
- **Text Transform** : Transformation du texte (par exemple, `uppercase`, `lowercase`).

#### Exemple de décoration typographique :

```php
$classNames[] = $this->textFontSizeDecorator->getClassName();
$classNames[] = $this->fontWeightDecorator->getClassName();
$classNames[] = $this->textAlignDecorator->getClassName();
```

### 2.3 Couleurs

Les couleurs peuvent être utilisées pour personnaliser les couleurs de texte et d'arrière-plan :

- **Text Color** : Couleur du texte.
- **Background Color** : Couleur de fond.

#### Exemple de décoration des couleurs :

```php
$classNames[] = $this->textColorDecorator->getClassName();
$classNames[] = $this->backgroundColorDecorator->getClassName();
```

### 2.4 Alignement Vertical

L'alignement vertical est souvent utilisé pour ajuster l'alignement des éléments au sein de conteneurs flexibles.

#### Exemple de décoration de l'alignement vertical :

```php
$decorator = new VerticalAlignDecorator($verticalAlignment);
$classNames[] = $decorator->getClassName();
```

### 2.5 Ombre

Les décorateurs d'ombre permettent de créer des effets d'ombre sur les éléments.

#### Exemple de décoration d'ombre :

```php
$decorator = new ShadowDecorator($shadow);
$classNames[] = $decorator->getClassName();
```

## 3. Exemple Complet de Création d'un Décorateur

Voici un exemple complet d'un décorateur qui gère plusieurs propriétés de typographie, d'espacement et de couleur :

```php
namespace Sc0rpi0V\Decorators;

class CustomStyleDecorator implements StyleDecorator
{
    private TextFontSizeDecorator $textFontSizeDecorator;
    private FontWeightDecorator $fontWeightDecorator;
    private PaddingTopDecorator $paddingTopDecorator;
    private TextColorDecorator $textColorDecorator;

    public function __construct($fontSize = 'medium', $fontWeight = '400', $paddingTop = '10px', $textColor = 'black')
    {
        $this->textFontSizeDecorator = new TextFontSizeDecorator($fontSize);
        $this->fontWeightDecorator = new FontWeightDecorator($fontWeight);
        $this->paddingTopDecorator = new PaddingTopDecorator($paddingTop);
        $this->textColorDecorator = new TextColorDecorator($textColor);
    }

    public function getClassName(): string
    {
        $classNames = [];
        
        // Ajout des décorateurs
        $classNames[] = $this->textFontSizeDecorator->getClassName();
        $classNames[] = $this->fontWeightDecorator->getClassName();
        $classNames[] = $this->paddingTopDecorator->getClassName();
        $classNames[] = $this->textColorDecorator->getClassName();

        // Retourne la chaîne de classes CSS
        return implode(' ', $classNames);
    }
}
```

## 4. Modifier un Décorateur Existant

Pour modifier un décorateur existant, il vous suffit de comprendre quelles propriétés vous souhaitez ajuster et de les modifier dans la méthode `getClassName()` ou d'ajouter de nouveaux décorateurs dans le constructeur.

Par exemple, pour ajouter un espacement horizontal (padding gauche/droite), vous pouvez ajouter un nouveau décorateur `PaddingLeftDecorator` et `PaddingRightDecorator` dans le constructeur.

## 5. Conclusion

Les décorateurs dans le contexte de Gutenberg et FSE permettent une gestion flexible et réutilisable des styles pour les blocs. En suivant cette structure, vous pouvez facilement créer de nouveaux décorateurs ou modifier ceux existants en fonction des besoins du projet.

Utilisez les propriétés disponibles pour ajouter des classes CSS dynamiques à vos blocs Gutenberg et personnalisez l'apparence en fonction des valeurs des attributs.

