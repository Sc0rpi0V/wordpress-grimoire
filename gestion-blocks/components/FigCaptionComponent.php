<?php

namespace Sc0rpi0V\Components;

// La classe FigCaptionComponent représente un composant de légende (<figcaption>) pour une image, une vidéo, ou un autre élément dans un bloc <figure>.
class FigCaptionComponent extends TokenComponent
{
    // Propriété privée qui contiendra le texte ou le contenu de la légende
    private string $children = '';

    // Méthode pour définir le contenu de la légende
    public function setChildren(string $children): self
    {
        // La légende est simplement un texte ou du contenu HTML à afficher à l'intérieur de <figcaption>
        $this->children = $children;
        return $this;  // Retourne l'objet pour permettre un chaînage de méthodes
    }

    // Méthode pour générer le code HTML (markup) du composant de légende
    public function getMarkup(): string
    {
        // Définit le tag HTML à utiliser comme <figcaption> (élément de légende dans <figure>)
        $this->setTagName('figcaption');
        
        // Ajoute le contenu de la légende (propriété $children) en tant qu'enfant du composant
        $this->addChild($this->children);

        // Retourne le code HTML généré par la méthode getMarkup() de la classe parente
        return parent::getMarkup();
    }
}
