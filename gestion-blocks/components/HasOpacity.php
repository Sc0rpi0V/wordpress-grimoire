<?php

namespace Sc0rpi0V\Components;

trait HasOpacity
{
    // Propriété privée pour stocker le niveau d'opacité (0 = opaque, 100 = transparent)
    private int $opacity = 0;

    /**
     * Méthode pour définir le niveau d'opacité.
     *
     * Cette méthode permet de définir l'opacité d'un élément, où 0 signifie entièrement opaque et 100 signifie entièrement transparent.
     *
     * @param int $opacity Le niveau d'opacité à définir (compris entre 0 et 100).
     * @return static L'instance actuelle de l'objet, pour permettre la chaîne de méthodes.
     */
    public function setOpacity(int $opacity): static
    {
        // Vérifie que l'opacité est dans la plage valide (0-100)
        if ($opacity < 0) {
            $opacity = 0; // Si l'opacité est inférieure à 0, la fixer à 0.
        } elseif ($opacity > 100) {
            $opacity = 100; // Si l'opacité est supérieure à 100, la fixer à 100.
        }

        // Définit l'opacité de l'élément
        $this->opacity = $opacity;

        // Retourne l'instance actuelle pour permettre l'enchaînement des appels de méthode
        return $this;
    }

    /**
     * Méthode pour obtenir le niveau d'opacité actuel.
     *
     * Cette méthode retourne le niveau d'opacité de l'élément.
     *
     * @return int Le niveau d'opacité de l'élément (compris entre 0 et 100).
     */
    public function getOpacity(): int
    {
        // Retourne l'opacité actuellement définie
        return $this->opacity;
    }
}
