<?php

namespace Sc0rpi0V\Decorators;

class IsStyleFillHoverDecorator implements StyleDecorator
{
    private string $color;

    // Constructeur qui initialise la couleur de l'élément
    public function __construct(string $color = '')
    {
        $this->color = $color;
    }

    // Méthode qui génère et retourne la classe CSS pour l'état hover
    public function getClassName(): string
    {
        // Tableaux définissant les couleurs de la bordure et de l'arrière-plan pour l'état hover
        $borderColors = [
            'tonic' => 'hover:border-secondary-600',
            'light' => 'hover:border-deep-10',
            'dark' => 'hover:border-deep-900',
        ];

        $backgroundColors = [
            'tonic' => 'hover:bg-secondary-600',
            'light' => 'hover:bg-deep-10',
            'dark' => 'hover:bg-deep-900',
        ];

        // Recherche des classes CSS pour la couleur spécifiée
        $borderColor = $borderColors[$this->color] ?? '';
        $backgroundColor = $backgroundColors[$this->color] ?? '';

        // Tableau pour stocker les classes CSS générées
        $classNames = [];
        $classNames[] = $borderColor;
        $classNames[] = $backgroundColor;

        // Ajout de la transition d'animation lors du survol
        $classNames[] = 'transition ease-in duration-300';

        // Retourne la chaîne de classes CSS combinées
        return implode(' ', $classNames);
    }
}
