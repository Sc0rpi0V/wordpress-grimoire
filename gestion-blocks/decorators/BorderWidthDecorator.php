<?php

namespace Sc0rpi0V\Decorators;

class BorderWidthDecorator implements StyleDecorator
{
    // Propriété privée '$width' qui représente la largeur de la bordure de l'élément.
    private string $width = '';

    // Le constructeur prend une largeur sous forme de chaîne de caractères et l'assigne à la propriété '$width'.
    public function __construct(string $width)
    {
        $this->width = $width;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondante à la largeur de la bordure.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de largeur à une classe CSS de bordure.
        $borderWidthClasses = [
            '1px' => 'border',    // Bordure de 1px
            '2px' => 'border-2',  // Bordure de 2px
            '4px' => 'border-4',  // Bordure de 4px
            '8px' => 'border-8',  // Bordure de 8px
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérifie si la largeur n'est pas vide et si elle existe dans le tableau des classes CSS.
        if (
            !empty($this->width) && // Vérifie que la largeur n'est pas vide.
            array_key_exists($this->width, $borderWidthClasses) // Vérifie si la largeur existe dans le tableau.
        ) {
            // Si la largeur est valide, assigner la classe CSS correspondante.
            $className = $borderWidthClasses[$this->width];
        }

        // Retourne la classe CSS correspondante à la largeur de la bordure.
        return $className;
    }
}
