<?php

namespace Sc0rpi0V\Components;

trait HasBackgroundParallax
{
    // Propriété privée pour définir si l'effet de parallaxe est activé ou non
    private bool $parallax = false;

    /**
     * Méthode pour activer ou désactiver l'effet de parallaxe.
     * 
     * @param bool $parallax True pour activer la parallaxe, False pour la désactiver.
     */
    public function setParallax(bool $parallax): void
    {
        // Affecte la valeur booléenne à la propriété $parallax
        $this->parallax = $parallax;
    }

    /**
     * Méthode pour vérifier si l'effet de parallaxe est activé.
     * 
     * @return bool Retourne True si la parallaxe est activée, False sinon.
     */
    public function hasParallax(): bool
    {
        return $this->parallax;
    }
}
