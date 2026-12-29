<?php

namespace Sc0rpi0V\Components;

class GalleryCompoundComponent extends TokenComponent
{
    // Propriété privée qui contiendra une liste d'images (tableau d'objets ImageCompoundComponent)
    private array $images = [];

    // Propriété privée pour la légende de la galerie, représentée par un objet de type FigCaptionComponent
    private FigCaptionComponent $figCaption;

    // Constructeur de la classe, initialisation du composant FigCaptionComponent
    public function __construct()
    {
        $this->figCaption = new FigCaptionComponent();
    }

    // Méthode pour obtenir la liste des images dans la galerie
    public function getImages(): array
    {
        return $this->images;
    }

    // Méthode pour ajouter une image à la galerie
    public function addImage(ImageCompoundComponent $image): self
    {
        // Ajoute un objet ImageCompoundComponent à la liste des images
        $this->images[] = $image;
        return $this;  // Retourne l'objet pour permettre un chaînage de méthodes
    }

    // Méthode pour obtenir le composant de la légende de la galerie (FigCaptionComponent)
    public function getFigCaptionComponent(): FigCaptionComponent
    {
        return $this->figCaption;
    }

    // Méthode pour générer le code HTML (markup) pour l'ensemble de la galerie
    public function getMarkup(): string
    {
        // Définit le tag HTML à utiliser comme <figure> pour encapsuler les images et la légende
        $this->setTagName('figure');

        // Pour chaque image dans la galerie, ajoute son code HTML au parent (la galerie)
        foreach ($this->images as $image) {
            // Ajoute chaque image (composant ImageCompoundComponent) à la galerie
            $this->addChild($image->getMarkup());
        }

        // Si la légende contient du contenu, ajoute-la à la galerie
        if (!empty($this->getFigCaptionComponent()->getChildren())) {
            $this->addChild($this->figCaption->getMarkup());
        }

        // Retourne le code HTML complet de la galerie en appelant la méthode getMarkup() de la classe parente
        return parent::getMarkup();
    }
}
