<?php

namespace Sc0rpi0V\Decorators;

class BorderRightWidthDecorator implements StyleDecorator
{
    // Propriété privée '$width' de type string qui représente la largeur de la bordure.
    private string $width = '';

    // Le constructeur prend une largeur (en chaîne de caractères) qui définit la largeur de la bordure droite.
    public function __construct(string $width)
    {
        // Affecte la largeur passée en paramètre à la propriété '$width'.
        $this->width = $width;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant à la largeur de la bordure droite.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de largeur possible à une classe CSS correspondant à la bordure droite.
        $borderRightWidthClasses = [
            '1px' => 'border-r',    // Bordure droite de 1px
            '2px' => 'border-r-2',  // Bordure droite de 2px
            '4px' => 'border-r-4',  // Bordure droite de 4px
            '8px' => 'border-r-8',  // Bordure droite de 8px
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérifie si la largeur spécifiée n'est pas vide et si elle existe dans le tableau des classes CSS.
        if (
            !empty($this->width) && // Vérifie que la propriété '$width' n'est pas vide.
            array_key_exists($this->width, $borderRightWidthClasses) // Vérifie si la valeur existe dans le tableau.
        ) {
            // Si la largeur est valide, la classe CSS correspondante est assignée à la variable '$className'.
            $className = $borderRightWidthClasses[$this->width];
        }

        // Retourne la classe CSS correspondant à la largeur de la bordure droite.
        return $className;
    }
}
