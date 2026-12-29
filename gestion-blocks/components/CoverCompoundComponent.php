<?php

namespace Sc0rpi0V\Components;

// Définition de la classe CoverCompoundComponent qui étend la classe TokenComponent
// Cette classe représente un composant qui peut être utilisé pour générer une couverture avec un fond vidéo ou image.
class CoverCompoundComponent extends TokenComponent
{
    // Utilisation de plusieurs traits pour gérer les comportements du fond : image, répétition, parallaxe, et opacité
    use HasBackgroundImage;
    use HasBackgroundRepeated;
    use HasBackgroundParallax;
    use HasOpacity;

    // Déclaration des propriétés privées
    private string $backgroundType = 'default'; // Le type de fond, par défaut 'default' (image)
    private string $contentPosition = ''; // Position du contenu à l'intérieur de la couverture

    // Déclaration des composants enfants
    private TokenComponent $backgroundDimContainer;
    private TokenComponent $innerContainer;
    private FigureComponent $imageContainer;
    private VideoComponent $videoComponent;
    private ImageComponent $imageComponent;

    // Constructeur, initialise les composants enfants
    public function __construct()
    {
        $this->backgroundDimContainer = new TokenComponent();
        $this->innerContainer = new TokenComponent();
        $this->imageContainer = new FigureComponent();
        $this->imageComponent = new ImageComponent();
        $this->videoComponent = new VideoComponent();
    }

    // Méthodes pour récupérer les composants enfants
    public function getBackgroundDimContainer(): TokenComponent
    {
        return $this->backgroundDimContainer;
    }

    public function getInnerContainer(): TokenComponent
    {
        return $this->innerContainer;
    }

    public function getImageContainer(): FigureComponent
    {
        return $this->imageContainer;
    }

    public function getVideoComponent(): VideoComponent
    {
        return $this->videoComponent;
    }

    public function getImageComponent(): ImageComponent
    {
        return $this->imageComponent;
    }

    // Méthode pour définir le type de fond (image ou vidéo)
    public function setBackgroundType(string $backgroundType): static
    {
        $this->backgroundType = $backgroundType;
        return $this;
    }

    // Méthode pour récupérer le type de fond
    public function getBackgroundType(): string
    {
        return $this->backgroundType;
    }

    // Méthode pour récupérer la position du contenu
    public function getContentPosition(): string
    {
        return $this->contentPosition;
    }

    // Méthode pour définir la position du contenu à l'intérieur de la couverture
    public function setContentPosition(string $contentPosition): static
    {
        $this->contentPosition = $contentPosition;
        return $this;
    }

    // Génère le code HTML (markup) pour l'élément de couverture
    public function getMarkup(): string
    {
        // Récupère les enfants (contenu à l'intérieur de la couverture) et les vide
        $children = $this->getChildren();
        $this->clearChildren();

        // Ajoute des classes CSS à l'élément courant (couverture)
        $this->addClass('wp-block-cover relative');

        // Gère les classes en fonction des options de fond
        if ($this->isRepeated() && empty($this->hasParallax())) {
            $this->addClass('bg-auto bg-repeat');
            $this->getImageContainer()->addClass('bg-auto bg-repeat');
        }

        if ($this->hasParallax() && empty($this->isRepeated())) {
            $this->addClass('bg-cover bg-no-repeat bg-fixed');
            $this->getImageContainer()->addClass('bg-cover bg-no-repeat bg-fixed');
        }

        if ($this->isRepeated() && $this->hasParallax()) {
            $this->addClass('bg-auto bg-repeat bg-fixed');
            $this->getImageContainer()->addClass('bg-auto bg-repeat bg-fixed');
        }

        // Prépare l'élément de fond (dim) en ajoutant une couleur d'arrière-plan et une opacité
        $this->getBackgroundDimContainer()->setTagName('span');
        $this->getBackgroundDimContainer()->addClass(
            'wp-block-cover__background has-background-color has-background-dim'
        );
        $this->addChild($this->getBackgroundDimContainer()->getMarkup());

        // En fonction du type de fond, prépare le fond vidéo ou l'image
        switch ($this->getBackgroundType()) {
            case 'video':
                $this->prepareVideoBackgroundMarkup();
                break;
            default:
                $this->prepareImageBackgroundMarkup();
                break;
        }

        // Définit la position du contenu à l'intérieur de la couverture
        $contentPositionClasses = [
            'top left' => 'items-start justify-start',
            'top center' => 'items-center justify-start',
            'top right' => 'items-end justify-start',
            'center left' => 'items-start justify-center',
            'center center' => 'items-center justify-center',
            'center right' => 'items-end justify-center',
            'bottom left' => 'items-start justify-end',
            'bottom center' => 'items-center justify-end',
            'bottom right' => 'items-end justify-end',
        ];

        // Applique la classe correspondant à la position du contenu
        $position = $this->getContentPosition();
        if (array_key_exists($position, $contentPositionClasses)) {
            $this->addClass($contentPositionClasses[$position]);
            $this->addClass('flex flex-col');
        }

        // Si des enfants existent, les ajoute à l'élément interne
        if (!empty($children)) {
            $this->getInnerContainer()->addClass('wp-block-cover__inner-container');
            $this->getInnerContainer()->addClass('relative z-20');
            $innerContent = join(' ', $children);
            $this->getInnerContainer()->addChild($innerContent);
            $this->addChild($this->getInnerContainer()->getMarkup());
        }

        // Retourne le code HTML final en appelant la méthode getMarkup() de la classe parente
        return parent::getMarkup();
    }

    // Prépare le code HTML pour un fond vidéo
    private function prepareVideoBackgroundMarkup(): void
    {
        // Configure le composant vidéo pour être utilisé comme fond
        $this->getVideoComponent()->addClass(
            'wp-block-cover__video-background absolute inset-0 h-full w-full object-cover intrinsic-ignore'
        );
        $this->getVideoComponent()->addAttribute('data-object-fit', 'cover');
        $this->getVideoComponent()->setSrc($this->getBackgroundImage());
        $this->getVideoComponent()->setPlaysInline(true);
        $this->getVideoComponent()->setMuted(true);
        $this->getVideoComponent()->setLoop(true);
        $this->getVideoComponent()->setAutoplay(true);

        // Ajoute le fond vidéo comme enfant
        $this->addChild($this->getVideoComponent()->getMarkup());
    }

    // Prépare le code HTML pour un fond image
    private function prepareImageBackgroundMarkup(): void
    {
        // Si une image de fond est définie, configure et ajoute l'image en fond
        if (!empty($this->getBackgroundImage())) {
            $this->getImageContainer()->addClass('wp-block-cover__image-background');
            $this->getImageComponent()->setSrc($this->getBackgroundImage());
            $this->getImageComponent()->addClass(
                'absolute inset-0 h-full w-full object-cover intrinsic-ignore'
            );
            $this->getImageContainer()->addChild(
                $this->getImageComponent()->getMarkup()
            );
            $this->addChild($this->getImageContainer()->getMarkup());
        }
    }
}
