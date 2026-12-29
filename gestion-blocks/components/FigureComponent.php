<?php

namespace Sc0rpi0V\Components;

// La classe FigureComponent représente un élément HTML <figure>.
// Cet élément est utilisé pour encapsuler un contenu multimédia (image, vidéo, graphique, etc.) avec une légende (figcaption).
class FigureComponent extends TokenComponent
{
    // Méthode pour générer le code HTML (markup) de l'élément <figure>
    public function getMarkup(): string
    {
        // Définit le tag HTML à utiliser comme <figure>, qui est un élément sémantique utilisé pour contenir un média avec une légende.
        $this->setTagName('figure');

        // Retourne le code HTML généré par la méthode getMarkup() de la classe parente TokenComponent
        return parent::getMarkup();
    }
}
