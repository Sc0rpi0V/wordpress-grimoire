<?php

namespace Sc0rpi0V\Decorators;

class BorderTopWidthDecorator implements StyleDecorator
{
    // Propriété privée '$width' de type string qui représente la largeur de la bordure supérieure.
    private string $width = '';

    // Le constructeur prend une largeur (en chaîne de caractères) qui définit la largeur de la bordure supérieure.
    public function __construct(string $width)
    {
        // Affecte la largeur passée en paramètre à la propriété '$width'.
        $this->width = $width;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant à la largeur de la bordure supérieure.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de largeur possible à une classe CSS correspondant à la bordure supérieure.
        $borderTopWidthClasses = [
            '1px' => 'border-t',    // Bordure supérieure de 1px
            '2px' => 'border-t-2',  // Bordure supérieure de 2px
            '4px' => 'border-t-4',  // Bordure supérieure de 4px
            '8px' => 'border-t-8',  // Bordure supérieure de 8px
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérifie si la largeur spécifiée n'est pas vide et si elle existe dans le tableau des classes CSS.
        if (
            !empty($this->width) && // Vérifie que la propriété '$width' n'est pas vide.
            array_key_exists($this->width, $borderTopWidthClasses) // Vérifie si la valeur existe dans le tableau.
        ) {
            // Si la largeur est valide, la classe CSS correspondante est assignée à la variable '$className'.
            $className = $borderTopWidthClasses[$this->width];
        }

        // Retourne la classe CSS correspondant à la largeur de la bordure supérieure.
        return $className;
    }
}
