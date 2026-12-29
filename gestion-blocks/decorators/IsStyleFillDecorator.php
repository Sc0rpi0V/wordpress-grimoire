<?php

namespace Sc0rpi0V\Decorators;

class IsStyleFillDecorator implements StyleDecorator
{
    private string $color;
    private IsStyleFillHoverDecorator $hoverDecorator;
    private IsStyleFillDisabledDecorator $disabledDecorator;

    // Constructeur qui initialise les propriétés
    public function __construct(string $color = '')
    {
        $this->color = $color;
        // Initialisation des décorateurs pour l'état hover et disabled
        $this->hoverDecorator = new IsStyleFillHoverDecorator($color);
        $this->disabledDecorator = new IsStyleFillDisabledDecorator($color);
    }

    // Méthode qui génère et retourne la classe CSS
    public function getClassName(): string
    {
        // Tableau de couleurs pour le texte en fonction de la couleur choisie
        $textColors = [
            'tonic' => 'text-white',
            'light' => 'text-deep-800',
            'dark' => 'text-white',
        ];

        // Tableau de couleurs pour la bordure en fonction de la couleur choisie
        $borderColors = [
            'tonic' => 'border-secondary-500',
            'light' => 'border-white',
            'dark' => 'border-deep-800',
        ];

        // Tableau de couleurs pour l'arrière-plan en fonction de la couleur choisie
        $backgroundColors = [
            'tonic' => 'bg-secondary-500',
            'light' => 'bg-deep-5',
            'dark' => 'bg-deep-800',
        ];

        // Assignation des classes CSS en fonction de la couleur sélectionnée
        $textColor = $textColors[$this->color] ?? '';
        $borderColor = $borderColors[$this->color] ?? '';
        $backgroundColor = $backgroundColors[$this->color] ?? '';

        // Tableau pour stocker les classes CSS générées
        $classNames = [];
        
        // Ajout des classes de base et des classes spécifiques à la couleur
        $classNames[] = 'is-style-fill';
        $classNames[] = $textColor;
        $classNames[] = $borderColor;
        $classNames[] = $backgroundColor;

        // Ajout des classes pour les états hover et disabled
        $classNames[] = $this->hoverDecorator->getClassName();
        $classNames[] = $this->disabledDecorator->getClassName();

        // Retourne la chaîne de classes CSS combinées
        return implode(' ', $classNames);
    }
}
