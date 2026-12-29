<?php

namespace Sc0rpi0V\Components;

trait HasBackgroundRepeated
{
    // Propriété privée pour savoir si l'image de fond doit être répétée ou non
    private bool $repeated = false;

    /**
     * Méthode pour activer ou désactiver la répétition de l'image de fond.
     * 
     * @param bool $repeated True pour activer la répétition, False pour la désactiver.
     */
    public function setRepeated(bool $repeated): void
    {
        // Affecte la valeur booléenne à la propriété $repeated
        $this->repeated = $repeated;
    }

    /**
     * Méthode pour vérifier si l'image de fond doit être répétée.
     * 
     * @return bool Retourne True si la répétition est activée, False sinon.
     */
    public function isRepeated(): bool
    {
        return $this->repeated;
    }
}
