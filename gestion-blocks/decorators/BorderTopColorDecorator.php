<?php

namespace Sc0rpi0V\Decorators;

class BorderTopColorDecorator implements StyleDecorator
{
    // Propriété privée '$color' de type string qui représente la couleur de la bordure supérieure.
    private string $color = '';

    // Le constructeur prend une couleur (en chaîne de caractères) qui définit la couleur de la bordure supérieure.
    public function __construct(string $color)
    {
        // Affecte la couleur passée en paramètre à la propriété '$color'.
        $this->color = $color;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant à la couleur de la bordure supérieure.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de couleur possible à une classe CSS correspondant à la bordure supérieure.
        $borderTopColorClasses = [
            'var:preset|color|white' => 'border-t-white',    // Bordure supérieure de couleur blanche
            'var:preset|color|deep-10' => 'border-t-deep-10',  // Bordure supérieure de couleur deep-10
            'var:preset|color|primary-500' => 'border-t-primary-500',  // Bordure supérieure de couleur primary-500
            'var:preset|color|primary-950' => 'border-t-primary-950',  // Bordure supérieure de couleur primary-950
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérifie si la couleur spécifiée n'est pas vide et si elle existe dans le tableau des classes CSS.
        if (
            !empty($this->color) && // Vérifie que la propriété '$color' n'est pas vide.
            array_key_exists($this->color, $borderTopColorClasses) // Vérifie si la valeur existe dans le tableau.
        ) {
            // Si la couleur est valide, la classe CSS correspondante est assignée à la variable '$className'.
            $className = $borderTopColorClasses[$this->color];
        }

        // Retourne la classe CSS correspondant à la couleur de la bordure supérieure.
        return $className;
    }
}
