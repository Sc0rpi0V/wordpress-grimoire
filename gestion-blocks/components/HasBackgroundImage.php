<?php

namespace Sc0rpi0V\Components;

trait HasBackgroundImage
{
    // Propriété privée qui stocke l'URL de l'image de fond
    private string $backgroundImage = '';

    /**
     * Méthode pour définir l'image de fond de l'objet.
     * 
     * @param string $url L'URL de l'image de fond à définir
     * 
     * @return static Retourne l'objet actuel pour permettre un chaînage de méthodes
     */
    public function setBackgroundImage(string $url): static
    {
        // Stocke l'URL de l'image de fond dans la propriété privée $backgroundImage
        $this->backgroundImage = $url;

        // Retourne l'objet actuel pour permettre un chaînage fluide de méthodes
        return $this;
    }

    /**
     * Méthode pour obtenir l'URL de l'image de fond.
     * 
     * @return string Retourne l'URL de l'image de fond
     */
    public function getBackgroundImage(): string
    {
        return $this->backgroundImage;
    }
}
