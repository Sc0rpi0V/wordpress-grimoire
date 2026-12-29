<?php

// Déclaration de l'espace de noms 'Decorators' pour organiser les classes décorateurs.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderRightColorDecorator' implémente l'interface 'StyleDecorator'.
// Elle permet d'ajouter une classe CSS correspondant à la couleur de la bordure droite d'un élément.
class BorderRightColorDecorator implements StyleDecorator
{
    // Propriété privée '$color' de type string qui représente la couleur de la bordure.
    private string $color = '';

    // Le constructeur prend une couleur (en chaîne de caractères) qui définit la couleur de la bordure droite.
    public function __construct(string $color)
    {
        // Affecte la couleur passée en paramètre à la propriété '$color'.
        $this->color = $color;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant à la couleur de la bordure droite.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de couleur possible à une classe CSS correspondant à la bordure droite.
        $borderRightColorClasses = [
            'var:preset|color|white' => 'border-r-white',          // Bordure droite blanche
            'var:preset|color|deep-10' => 'border-r-deep-10',      // Bordure droite de couleur 'deep-10'
            'var:preset|color|primary-500' => 'border-r-primary-500', // Bordure droite de couleur 'primary-500'
            'var:preset|color|primary-950' => 'border-r-primary-950', // Bordure droite de couleur 'primary-950'
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérifie si la couleur spécifiée n'est pas vide et si elle existe dans le tableau des classes CSS.
        if (
            !empty($this->color) && // Vérifie que la propriété '$color' n'est pas vide.
            array_key_exists($this->color, $borderRightColorClasses) // Vérifie si la valeur existe dans le tableau.
        ) {
            // Si la couleur est valide, la classe CSS correspondante est assignée à la variable '$className'.
            $className = $borderRightColorClasses[$this->color];
        }

        // Retourne la classe CSS correspondant à la couleur de la bordure droite.
        return $className;
    }
}
