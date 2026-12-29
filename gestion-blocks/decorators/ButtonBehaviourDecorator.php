<?php

namespace Sc0rpi0V\Decorators;

class ButtonBehaviourDecorator implements StyleDecorator
{
    // La méthode 'getClassName' retourne la classe CSS qui applique le style à un bouton.
    public function getClassName(): string
    {
        // Retourne la classe CSS associée à un bouton avec un comportement spécifique
        return 'border-2 inline-flex items-center gap-2 py-3 px-6 rounded-full';
    }
}