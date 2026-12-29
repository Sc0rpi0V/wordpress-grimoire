<?php

namespace Sc0rpi0V\Components;

class ImageCompoundComponent extends TokenComponent
{
    // Déclaration des propriétés pour contenir les composants internes
    private FigureComponent $figure;      // Composant représentant la balise <figure>
    private ImageComponent $image;        // Composant représentant l'image <img>
    private FigCaptionComponent $figCaption; // Composant représentant la légende de l'image <figcaption>
    private LinkComponent $link;          // Composant représentant un lien <a>

    /**
     * Constructeur qui initialise les composants internes.
     */
    public function __construct()
    {
        $this->figure = new FigureComponent();        // Initialisation du composant FigureComponent
        $this->image = new ImageComponent();          // Initialisation du composant ImageComponent
        $this->figCaption = new FigCaptionComponent(); // Initialisation du composant FigCaptionComponent
        $this->link = new LinkComponent();            // Initialisation du composant LinkComponent
    }

    /**
     * Méthode pour obtenir le composant FigureComponent.
     * 
     * @return FigureComponent Le composant figure.
     */
    public function getFigureComponent(): FigureComponent
    {
        return $this->figure;
    }

    /**
     * Méthode pour obtenir le composant ImageComponent.
     * 
     * @return ImageComponent Le composant image.
     */
    public function getImageComponent(): ImageComponent
    {
        return $this->image;
    }

    /**
     * Méthode pour obtenir le composant FigCaptionComponent.
     * 
     * @return FigCaptionComponent Le composant légende.
     */
    public function getFigCaptionComponent(): FigCaptionComponent
    {
        return $this->figCaption;
    }

    /**
     * Méthode pour obtenir le composant LinkComponent.
     * 
     * @return LinkComponent Le composant lien.
     */
    public function getLinkComponent(): LinkComponent
    {
        return $this->link;
    }

    /**
     * Méthode pour générer le code HTML complet pour l'image avec sa figure et sa légende, 
     * incluant un lien si applicable.
     * 
     * @return string Le code HTML complet pour l'image avec les composants associés.
     */
    public function getMarkup(): string
    {
        // Si la source de l'image (src) est vide, ne rien retourner
        if (empty($this->getImageComponent()->getSrc())) {
            return '';
        }

        // Si un lien est défini (l'attribut href du lien est non vide)
        if (!empty($this->getLinkComponent()->getHref())) {
            // Ajouter l'image en tant qu'enfant du lien
            $this->getLinkComponent()->addChild(
                $this->getImageComponent()->getMarkup()
            );
            // Ajouter le lien en tant qu'enfant de la figure
            $this->getFigureComponent()->addChild(
                $this->getLinkComponent()->getMarkup()
            );
        } else {
            // Ajouter directement l'image à la figure si aucun lien
            $this->getFigureComponent()->addChild(
                $this->getImageComponent()->getMarkup()
            );
        }

        // Si la légende (figcaption) a des enfants, les ajouter à la figure
        if (!empty($this->getFigCaptionComponent()->getChildren())) {
            $this->getFigureComponent()->addChild(
                $this->getFigCaptionComponent()->getMarkup()
            );
        }

        // Retourner le code HTML de la figure avec ses enfants (image et légende)
        return $this->getFigureComponent()->getMarkup();
    }
}
