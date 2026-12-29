<?php

namespace Sc0rpi0V\Decorators;

class IsStyleLinkDecorator implements StyleDecorator
{
    private string $color;
    private IsStyleLinkHoverDecorator $hoverDecorator;
    private IsStyleLinkDisabledDecorator $disabledDecorator;

    // Le constructeur initialise la couleur et crée les décorateurs pour hover et disabled
    public function __construct(string $color = '')
    {
        $this->color = $color;
        $this->hoverDecorator = new IsStyleLinkHoverDecorator($color);
        $this->disabledDecorator = new IsStyleLinkDisabledDecorator($color);
    }

    // Cette méthode retourne la classe CSS générée pour le lien
    public function getClassName(): string
    {
        // Définition des couleurs de texte pour différentes couleurs
        $textColors = [
            'tonic' => 'text-secondary-500',
            'light' => 'text-white',
            'dark' => 'text-deep-800',
        ];

        // Recherche de la classe CSS de la couleur spécifiée
        $textColor = $textColors[$this->color] ?? '';

        // Initialisation du tableau de classes CSS
        $classNames = [];
        $classNames[] = 'is-style-link';          // Classe de base pour le style de lien
        $classNames[] = 'border-transparent';     // Classe pour rendre la bordure transparente
        $classNames[] = '!bg-transparent';        // Classe pour rendre l'arrière-plan transparent
        $classNames[] = 'underline';              // Classe pour souligner le lien
        $classNames[] = 'underline-offset-8';     // Classe pour ajouter un décalage au soulignement
        $classNames[] = $textColor;               // Classe pour appliquer la couleur de texte

        // Ajout des classes pour l'état hover et disabled via les décorateurs
        $classNames[] = $this->hoverDecorator->getClassName();
        $classNames[] = $this->disabledDecorator->getClassName();

        // Retourne les classes CSS concaténées sous forme de chaîne
        return implode(' ', $classNames);
    }
}
