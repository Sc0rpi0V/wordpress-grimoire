<?php

// Déclaration de l'espace de noms 'Decorators', pour que la classe fasse partie de cet espace de noms.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderLeftColorDecorator' implémente l'interface 'StyleDecorator'.
// Cette classe permet de définir la couleur de la bordure gauche d'un élément en ajoutant une classe CSS.
class BorderLeftColorDecorator implements StyleDecorator
{
    // Propriété privée '$color' de type string qui représente la couleur de la bordure gauche.
    private string $color = '';

    // Le constructeur prend un argument de type string représentant la couleur de la bordure gauche.
    // Ce paramètre est utilisé pour initialiser la propriété '$color' de la classe.
    public function __construct(string $color)
    {
        // L'argument '$color' est assigné à la propriété '$color' pour définir la couleur de la bordure gauche.
        $this->color = $color;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant à la couleur de la bordure gauche.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de couleur possible à la classe CSS correspondante pour la bordure gauche.
        $borderLeftColorClasses = [
            'var:preset|color|white' => 'border-l-white',           // Bordure gauche de couleur blanche
            'var:preset|color|deep-10' => 'border-l-deep-10',       // Bordure gauche de couleur profonde 10
            'var:preset|color|primary-500' => 'border-l-primary-500', // Bordure gauche de couleur primaire 500
            'var:preset|color|primary-950' => 'border-l-primary-950', // Bordure gauche de couleur primaire 950
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérification que la propriété '$color' n'est pas vide et que la valeur spécifiée existe dans le tableau des classes.
        if (
            !empty($this->color) && // Vérifie que la propriété '$color' n'est pas vide.
            array_key_exists($this->color, $borderLeftColorClasses) // Vérifie si la couleur spécifiée existe dans le tableau des classes CSS.
        ) {
            // Si la couleur est valide, on assigne la classe CSS correspondante à la variable '$className'.
            $className = $borderLeftColorClasses[$this->color];
        }

        // Retourne la classe CSS correspondant à la couleur de la bordure gauche, ou une chaîne vide si la couleur est invalide.
        return $className;
    }
}
