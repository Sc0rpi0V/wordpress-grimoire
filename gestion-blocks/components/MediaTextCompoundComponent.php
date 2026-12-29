<?php

namespace Sc0rpi0V\Components;

class MediaTextCompoundComponent extends TokenComponent
{
    /**
     * @var ImageComponent $imageComponent Composant de gestion de l'image.
     */
    private ImageComponent $imageComponent;

    /**
     * @var TokenComponent $mediaContainer Conteneur pour le média.
     */
    private TokenComponent $mediaContainer;

    /**
     * @var TokenComponent $contentContainer Conteneur pour le contenu textuel.
     */
    private TokenComponent $contentContainer;

    /**
     * @var string $media Position du média par rapport au texte.
     */
    private string $media = '';

    /**
     * @var string $position Position horizontale du média.
     */
    private string $position = '';

    /**
     * @var string $align Alignement vertical du média/texte.
     */
    private string $align = '';

    /**
     * @var bool $stackOnMobile Indique si les éléments doivent s'empiler sur mobile.
     */
    private bool $stackOnMobile = true;

    /**
     * Constructeur initialisant les composants nécessaires.
     */
    public function __construct()
    {
        $this->imageComponent = new ImageComponent();
        $this->mediaContainer = new TokenComponent();
        $this->contentContainer = new TokenComponent();
    }

    // Getter et Setter pour le conteneur de média
    public function getMediaContainer(): TokenComponent
    {
        return $this->mediaContainer;
    }

    // Getter et Setter pour le composant image
    public function getImageComponent(): ImageComponent
    {
        return $this->imageComponent;
    }

    // Getter et Setter pour le conteneur de contenu
    public function getContentContainer(): TokenComponent
    {
        return $this->contentContainer;
    }

    // Setter et Getter pour la position du média
    public function setMediaPosition(string $position): static
    {
        $this->position = $position;
        return $this;
    }

    public function getMediaPosition(): string
    {
        return $this->position;
    }

    // Setter et Getter pour l'alignement vertical
    public function setVerticalAlignmentMediaText(string $align): static
    {
        $this->align = $align;
        return $this;
    }

    public function getVerticalAlignmentMediaText(): string
    {
        return $this->align;
    }

    // Setter et Getter pour le stacking sur mobile
    public function setStackOnMobile(bool $stack): void
    {
        $this->stackOnMobile = $stack;
    }

    public function getStackOnMobile(): bool
    {
        return $this->stackOnMobile;
    }

    /**
     * Génère le balisage HTML du composant Media/Text.
     *
     * @return string Le HTML généré pour le composant.
     */
    public function getMarkup(): string
    {
        $this->addClass('wp-block-media-text');
        $this->contentContainer->addClass('wp-block-media-text__content');

        // Classes CSS pour l'alignement vertical
        $verticalAlignmentMediaTextClasses = [
            'top' => 'self-start',
            'bottom' => 'self-end',
            'center' => 'self-center',
        ];

        // Applique l'alignement vertical si défini
        $verticalAlignmentMediaText = $this->getVerticalAlignmentMediaText();
        if (array_key_exists($verticalAlignmentMediaText, $verticalAlignmentMediaTextClasses)) {
            $this->addClass($verticalAlignmentMediaTextClasses[$verticalAlignmentMediaText]);
        }

        if (!empty($verticalAlignmentMediaText)) {
            $this->contentContainer->addClass($verticalAlignmentMediaTextClasses[$verticalAlignmentMediaText]);
            $this->mediaContainer->addClass($verticalAlignmentMediaTextClasses[$verticalAlignmentMediaText]);
            $this->setVerticalAlignmentMediaText('');
        }

        // Ajoute les enfants au conteneur de contenu
        foreach ($this->getChildren() as $child) {
            $this->contentContainer->addChild($child);
        }
        $this->clearChildren();

        // Configuration du conteneur média
        $this->mediaContainer->addClass('wp-block-media-text__media');
        $this->mediaContainer->addChild($this->getImageComponent()->getMarkup());
        $this->mediaContainer->addClass('col-span-1');
        $this->contentContainer->addClass('col-span-1');

        // Gestion de la position du média
        $mediaPosition = $this->getMediaPosition();
        if (!empty($mediaPosition)) {
            $this->addClass('media-on-the-right');
            $this->mediaContainer->addClass('lg:order-2');
        }

        // Gestion du stacking sur mobile
        if (!$this->getStackOnMobile()) {
            $this->addClass('grid-cols-2');
            $this->removeClass('grid-cols-1');
        }

        // Ajout des conteneurs média et contenu au composant principal
        $this->addChild($this->mediaContainer->getMarkup());
        $this->addChild($this->contentContainer->getMarkup());

        return parent::getMarkup();
    }
}
