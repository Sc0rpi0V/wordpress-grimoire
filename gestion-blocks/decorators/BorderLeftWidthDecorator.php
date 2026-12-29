<?php

// Déclaration de l'espace de noms 'Decorators' pour organiser le code dans un espace spécifique.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderLeftWidthDecorator' implémente l'interface 'StyleDecorator'.
// Cette classe permet de définir la largeur de la bordure gauche d'un élément en ajoutant une classe CSS.
class BorderLeftWidthDecorator implements StyleDecorator
{
    // Propriété privée '$width' de type string qui représente la largeur de la bordure gauche.
    private string $width = '';

    // Le constructeur prend un argument de type string représentant la largeur de la bordure gauche (par exemple, '2px').
    // Cette valeur est utilisée pour initialiser la propriété '$width' de la classe.
    public function __construct(string $width)
    {
        // L'argument '$width' est assigné à la propriété '$width' pour définir la largeur de la bordure gauche.
        $this->width = $width;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondante à la largeur de la bordure gauche.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de largeur possible à la classe CSS correspondante pour la bordure gauche.
        $borderLeftWidthClasses = [
            '1px' => 'border-l',   // Bordure gauche de 1px
            '2px' => 'border-l-2', // Bordure gauche de 2px
            '4px' => 'border-l-4', // Bordure gauche de 4px
            '8px' => 'border-l-8', // Bordure gauche de 8px
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérification que la propriété '$width' n'est pas vide et que la valeur spécifiée existe dans le tableau des classes.
        if (
            !empty($this->width) && // Vérifie que la propriété '$width' n'est pas vide.
            array_key_exists($this->width, $borderLeftWidthClasses) // Vérifie si la largeur spécifiée existe dans le tableau des classes CSS.
        ) {
            // Si la largeur est valide, on assigne la classe CSS correspondante à la variable '$className'.
            $className = $borderLeftWidthClasses[$this->width];
        }

        // Retourne la classe CSS correspondant à la largeur de la bordure gauche, ou une chaîne vide si la largeur est invalide.
        return $className;
    }
}
