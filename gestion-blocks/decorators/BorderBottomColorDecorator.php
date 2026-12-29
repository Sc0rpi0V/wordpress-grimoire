<?php

// Déclaration de l'espace de noms 'Decorators', indiquant que cette classe fait partie de cet espace de noms.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderBottomColorDecorator' implémente l'interface 'StyleDecorator'.
// Cette classe permet de définir la couleur de la bordure inférieure d'un élément en ajoutant une classe CSS.
class BorderBottomColorDecorator implements StyleDecorator
{
    // Propriété privée '$color' de type string qui représente la couleur de la bordure inférieure.
    // Elle est initialisée à une chaîne vide par défaut.
    private string $color = '';

    // Le constructeur prend un argument de type string représentant la couleur de la bordure inférieure.
    // Ce paramètre est utilisé pour initialiser la propriété '$color' de la classe.
    public function __construct(string $color)
    {
        // L'argument '$color' est affecté à la propriété '$color' pour définir la couleur de la bordure inférieure.
        $this->color = $color;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant à la couleur de la bordure inférieure.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de couleur possible à la classe CSS correspondante.
        // Les clés correspondent aux valeurs d'entrée possibles pour la couleur, et les valeurs sont les classes CSS associées.
        $borderBottomColorClasses = [
            'var:preset|color|white' => 'border-b-white',   // Bordure inférieure blanche.
            'var:preset|color|deep-10' => 'border-b-deep-10', // Bordure inférieure de couleur 'deep-10'.
            'var:preset|color|primary-500' => 'border-b-primary-500', // Bordure inférieure de couleur primaire 500.
            'var:preset|color|primary-950' => 'border-b-primary-950', // Bordure inférieure de couleur primaire 950.
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérification que la propriété '$color' n'est pas vide et que la valeur spécifiée existe dans le tableau des classes.
        if (
            !empty($this->color) && // Vérifie que la propriété '$color' n'est pas une chaîne vide.
            array_key_exists($this->color, $borderBottomColorClasses) // Vérifie si la couleur spécifiée existe dans le tableau des classes CSS.
        ) {
            // Si la couleur est valide, on assigne la classe CSS correspondante à la variable '$className'.
            $className = $borderBottomColorClasses[$this->color];
        }

        // Retourne la classe CSS correspondante pour la bordure inférieure, ou une chaîne vide si la couleur est invalide.
        return $className;
    }
}
