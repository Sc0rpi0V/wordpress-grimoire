<?php

namespace Sc0rpi0V\Decorators;

class ListBehaviourDecorator implements StyleDecorator
{
    private bool $isOrdered = false;

    // Le constructeur accepte un paramètre booléen pour définir si la liste est ordonnée ou non
    public function __construct(bool $isOrdered = false)
    {
        $this->isOrdered = $isOrdered;
    }

    public function getClassName(): string
    {
        // Liste de classes de base pour définir le comportement de la liste avec Flexbox
        $classNames = ['flex', 'flex-wrap', 'flex-col'];

        // Si la liste est ordonnée, ajoute la classe 'list-decimal', sinon 'list-disc'
        $classNames[] = $this->isOrdered ? 'list-decimal' : 'list-disc';

        // Retourne la chaîne de classes CSS séparées par des espaces
        return implode(' ', $classNames);
    }
}
