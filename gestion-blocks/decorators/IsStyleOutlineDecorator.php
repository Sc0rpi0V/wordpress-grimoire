<?php

namespace Sc0rpi0V\Decorators;

class IsStyleOutlineDecorator implements StyleDecorator
{
    private string $color;
    private IsStyleOutlineHoverDecorator $hoverDecorator;
    private IsStyleOutlineDisabledDecorator $disabledDecorator;

    // Le constructeur initialise la couleur et crée les décorateurs pour hover et disabled
    public function __construct(string $color = '')
    {
        $this->color = $color;
        $this->hoverDecorator = new IsStyleOutlineHoverDecorator($color);
        $this->disabledDecorator = new IsStyleOutlineDisabledDecorator($color);
    }

    // Cette méthode retourne la classe CSS générée pour le style outline
    public function getClassName(): string
    {
        // Définition des couleurs de texte et de bordure pour différentes couleurs
        $textColors = [
            'tonic' => 'text-secondary-500',
            'light' => 'text-white',
            'dark' => 'text-deep-800',
        ];

        $borderColors = [
            'tonic' => 'border-secondary-500',
            'light' => 'border-white',
            'dark' => 'border-deep-800',
        ];

        // Recherche des classes CSS de la couleur spécifiée pour le texte et la bordure
        $textColor = $textColors[$this->color] ?? '';
        $borderColor = $borderColors[$this->color] ?? '';

        // Initialisation du tableau de classes CSS
        $classNames = [];
        $classNames[] = 'is-style-outline';  // Classe de base pour le style outline
        $classNames[] = 'bg-transparent';    // Classe pour rendre l'arrière-plan transparent
        $classNames[] = $textColor;          // Classe pour appliquer la couleur du texte
        $classNames[] = $borderColor;        // Classe pour appliquer la couleur de la bordure

        // Ajout des classes pour l'état hover et disabled via les décorateurs
        $classNames[] = $this->hoverDecorator->getClassName();
        $classNames[] = $this->disabledDecorator->getClassName();

        // Retourne les classes CSS concaténées sous forme de chaîne
        return implode(' ', $classNames);
    }
}
