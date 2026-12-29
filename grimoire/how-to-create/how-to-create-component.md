# Documentation de création et de modification d'un composant pour WordPress FSE avec Gutenberg

Cette documentation explique comment créer un composant personnalisé en utilisant les propriétés disponibles dans les classes des composants pour le **Full Site Editing (FSE)** de WordPress et Gutenberg. Vous trouverez ici des exemples sur la création et la modification des composants afin d'ajouter des fonctionnalités ou personnaliser un composant existant.

## Structure d'un composant

Un composant est une représentation d'un élément HTML avec des fonctionnalités supplémentaires qui permettent de manipuler son comportement et son apparence. Les composants peuvent être utilisés pour créer des blocs, des sections, des éléments de contenu, etc., dans l'éditeur de blocs Gutenberg.

Chaque composant hérite généralement de la classe `TokenComponent`, qui contient des méthodes communes pour gérer les balises HTML, les attributs, les classes, les enfants et les styles.

### 1. Classes principales

Les classes que vous avez fournies se basent principalement sur l'héritage de `TokenComponent` et utilisent des traits pour ajouter des fonctionnalités comme la gestion des classes, des attributs, des enfants et des styles.

#### Exemple de classe de composant :

```php
namespace Sc0rpi0V\Components;

class MonComposant extends TokenComponent
{
    // Propriétés et méthodes spécifiques
}
```

- **TokenComponent** : C'est la classe de base pour chaque composant, permettant de manipuler les balises, les classes, les attributs et les enfants HTML.
- **Traits utilisés** :
  - `HasClasses` : Gère les classes CSS.
  - `HasAttributes` : Gère les attributs HTML.
  - `HasChildren` : Permet d'ajouter des enfants à un composant.
  - `HasCustomStyles` : Permet d'ajouter des styles personnalisés.

### 2. Attributs principaux des composants

Les composants peuvent contenir plusieurs propriétés pour définir leurs comportements :

- **TagName** : Définit le nom de la balise HTML utilisée pour ce composant. Par défaut, il est défini sur `div`, mais il peut être modifié via la méthode `setTagName()`.
- **Classes** : Chaque composant peut ajouter des classes CSS à son balisage via la méthode `addClass()`.
- **Attributs** : Vous pouvez ajouter des attributs HTML via la méthode `addAttribute()`.
- **Enfants** : Un composant peut avoir des enfants qui seront insérés dans la balise principale via la méthode `addChild()`.

#### Exemple de gestion des classes et des attributs :

```php
$this->addClass('mon-composant-class');
$this->addAttribute('data-id', '123');
```

### 3. Exemple de composant : Liste (ListComponent)

Un exemple de composant pourrait être une **liste** qui peut être ordonnée ou non. Voici comment vous pouvez créer un tel composant :

```php
namespace Sc0rpi0V\Components;

class ListComponent extends TokenComponent
{
    private bool $ordered = false;
    private string $type = 'disc';
    private int $start = 1;

    public function ordered(bool $ordered = true): void
    {
        $this->ordered = $ordered;
    }

    public function getMarkup(): string
    {
        $this->setTagName($this->isOrdered() ? 'ol' : 'ul');
        
        if ($this->isOrdered() && $this->getStart() > 1) {
            $this->addAttribute('start', $this->getStart());
        }

        return parent::getMarkup();
    }
}
```

#### Propriétés importantes dans ce composant :
- **ordered** : Si la liste est ordonnée (éléments numérotés).
- **type** : Le type de puce (par défaut `disc`).
- **start** : L'index de départ pour une liste ordonnée.

### 4. Exemple de composant : Vidéo (VideoComponent)

Voici un autre exemple avec un composant vidéo. Le composant vidéo permet de définir des propriétés comme la source de la vidéo, les options de lecture, etc.

```php
namespace Sc0rpi0V\Components;

class VideoComponent extends TokenComponent
{
    protected string $src = '';
    protected bool $playsInline = false;
    protected bool $muted = false;
    protected bool $loop = false;
    protected bool $autoplay = false;
    protected bool $controls = false;

    public function getMarkup(): string
    {
        if (empty($this->getSrc())) {
            return '';
        }

        $this->addAttribute('src', $this->getSrc());
        // Ajout d'attributs supplémentaires...
        
        return parent::getMarkup();
    }
}
```

#### Propriétés importantes dans ce composant :
- **src** : La source de la vidéo.
- **playsInline** : Lecture de la vidéo sans mode plein écran.
- **muted** : Lecture en mode muet.
- **loop** : Boucle de la vidéo.
- **autoplay** : Lecture automatique.
- **controls** : Affichage des contrôles vidéo.

### 5. Exemple de composant : Lien Social (SocialLinkComponent)

Les liens sociaux sont également des composants courants. Voici un exemple d'un composant pour un lien social :

```php
namespace Sc0rpi0V\Components;

class SocialLinkComponent extends TokenComponent
{
    private string $href = '';
    private string $service = '';

    public function getMarkup(): string
    {
        // Logique de préparation du lien selon le service (Facebook, LinkedIn, Youtube)
        return parent::getMarkup();
    }
}
```

#### Propriétés importantes dans ce composant :
- **href** : L'URL du lien.
- **service** : Le service social (ex. : Facebook, LinkedIn, Youtube).

### 6. Ajouter des décorateurs (StyleDecorator)

Les composants peuvent également être décorés avec des styles. Vous pouvez utiliser la classe `StyleDecorator` pour appliquer des styles personnalisés.

```php
namespace Sc0rpi0V\Components;

use Sc0rpi0V\Decorators\StyleDecorator;

class MonComposant extends TokenComponent
{
    public function __construct()
    {
        $decorator = new StyleDecorator();
        $decorator->setClassName('custom-class');
        $this->addDecorator($decorator);
    }
}
```

#### Fonctionnalité :
- **StyleDecorator** : Permet d'ajouter des styles CSS spécifiques à un composant.

### 7. Générer le balisage HTML

Chaque composant peut générer son balisage HTML via la méthode `getMarkup()`. Cette méthode utilise tous les attributs, classes, enfants et autres configurations pour créer un HTML complet.

```php
echo $monComposant->getMarkup();
```

### Conclusion

En suivant cette approche, vous pouvez créer des composants personnalisés pour votre projet WordPress FSE en utilisant les classes de base et les traits fournis. Vous pouvez également les modifier pour ajouter de nouvelles fonctionnalités ou pour personnaliser l'apparence et le comportement de vos composants selon les besoins.

N'oubliez pas de tester chaque composant pour vous assurer qu'il répond bien aux exigences de votre projet.
