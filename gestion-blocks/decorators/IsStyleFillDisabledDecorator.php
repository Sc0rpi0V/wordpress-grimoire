<?php

namespace Sc0rpi0V\Decorators;

class IsStyleFillDisabledDecorator implements StyleDecorator
{
    private string $color;

    // Constructeur qui initialise la couleur de l'élément
    public function __construct(string $color = '')
    {
        $this->color = $color;
    }

    // Méthode qui génère et retourne la classe CSS pour l'état disabled
    public function getClassName(): string
    {
        // Tableaux définissant les couleurs de la bordure et de l'arrière-plan pour l'état disabled
        $borderColors = [
            'tonic' => 'disabled:border-secondary-200',
            'light' => 'disabled:border-deep-10',
            'dark' => 'disabled:border-deep-10',
        ];

        $backgroundColors = [
            'tonic' => 'disabled:bg-secondary-200',
            'light' => 'disabled:bg-deep-5',
            'dark' => 'disabled:bg-deep-10',
        ];

        // Recherche des classes CSS pour la couleur spécifiée
        $borderColor = $borderColors[$this->color] ?? '';
        $backgroundColor = $backgroundColors[$this->color] ?? '';

        // Tableau pour stocker les classes CSS générées
        $classNames = [];
        $classNames[] = $backgroundColor;
        $classNames[] = $borderColor;

        // Retourne la chaîne de classes CSS combinées
        return implode(' ', $classNames);
    }
}
