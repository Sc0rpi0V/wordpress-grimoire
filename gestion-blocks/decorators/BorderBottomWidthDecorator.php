<?php

// Déclaration de l'espace de noms 'Decorators', indiquant que cette classe fait partie de cet espace de noms.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderBottomWidthDecorator' implémente l'interface 'StyleDecorator'.
// Cette classe permet de définir la largeur de la bordure inférieure d'un élément en ajoutant une classe CSS.
class BorderBottomWidthDecorator implements StyleDecorator
{
    // Propriété privée '$width' de type string qui représente la largeur de la bordure inférieure.
    // Elle est initialisée à une chaîne vide par défaut.
    private string $width = '';

    // Le constructeur prend un argument de type string représentant la largeur de la bordure inférieure.
    // Ce paramètre est utilisé pour initialiser la propriété '$width' de la classe.
    public function __construct(string $width)
    {
        // L'argument '$width' est affecté à la propriété '$width' pour définir la largeur de la bordure inférieure.
        $this->width = $width;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant à la largeur de la bordure inférieure.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de largeur possible à la classe CSS correspondante.
        // Les clés correspondent aux valeurs d'entrée possibles pour la largeur, et les valeurs sont les classes CSS associées.
        $borderBottomWidthClasses = [
            '1px' => 'border-b',  // Bordure inférieure de 1px.
            '2px' => 'border-b-2', // Bordure inférieure de 2px.
            '4px' => 'border-b-4', // Bordure inférieure de 4px.
            '8px' => 'border-b-8', // Bordure inférieure de 8px.
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérification que la propriété '$width' n'est pas vide et que la valeur spécifiée existe dans le tableau des classes.
        if (
            !empty($this->width) && // Vérifie que la propriété '$width' n'est pas une chaîne vide.
            array_key_exists($this->width, $borderBottomWidthClasses) // Vérifie si la largeur spécifiée existe dans le tableau des classes CSS.
        ) {
            // Si la largeur est valide, on assigne la classe CSS correspondante à la variable '$className'.
            $className = $borderBottomWidthClasses[$this->width];
        }

        // Retourne la classe CSS correspondante pour la largeur de la bordure inférieure, ou une chaîne vide si la largeur est invalide.
        return $className;
    }
}
