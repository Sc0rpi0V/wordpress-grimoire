<?php

// Déclaration de l'espace de noms 'Decorators', indiquant que cette classe fait partie de cet espace de noms.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderColorDecorator' implémente l'interface 'StyleDecorator'.
// Cette classe permet de définir la couleur de la bordure d'un élément en ajoutant une classe CSS.
class BorderColorDecorator implements StyleDecorator
{
    // Propriété privée '$borderColor' de type string qui représente la couleur de la bordure.
    // Elle est initialisée à une chaîne vide par défaut.
    private string $borderColor = '';

    // Le constructeur prend un argument de type string représentant la couleur de la bordure.
    // Ce paramètre est utilisé pour initialiser la propriété '$borderColor' de la classe.
    public function __construct(string $borderColor)
    {
        // L'argument '$borderColor' est affecté à la propriété '$borderColor' pour définir la couleur de la bordure.
        $this->borderColor = $borderColor;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant à la couleur de la bordure.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de couleur possible à la classe CSS correspondante pour la bordure.
        $borderColorClasses = [
            'transparent' => 'border-transparent',        // Bordure transparente
            'primary-950' => 'border-primary-950 text-white',  // Bordure de couleur primaire 950 avec texte blanc
            'primary-900' => 'border-primary-900 text-white',  // Bordure de couleur primaire 900 avec texte blanc
            'primary-800' => 'border-primary-800 text-white',  // Bordure de couleur primaire 800 avec texte blanc
            'primary-700' => 'border-primary-700 text-white',  // Bordure de couleur primaire 700 avec texte blanc
            'primary-600' => 'border-primary-600 text-white',  // Bordure de couleur primaire 600 avec texte blanc
            'primary-500' => 'border-primary-500',        // Bordure de couleur primaire 500
            'primary-400' => 'border-primary-400',        // Bordure de couleur primaire 400
            'primary-300' => 'border-primary-300',        // Bordure de couleur primaire 300
            'primary-200' => 'border-primary-200',        // Bordure de couleur primaire 200
            'primary-100' => 'border-primary-100',        // Bordure de couleur primaire 100
            'primary-50' => 'border-primary-50',          // Bordure de couleur primaire 50
            'secondary-600' => 'border-secondary-600',    // Bordure de couleur secondaire 600
            'secondary-500' => 'border-secondary-500',    // Bordure de couleur secondaire 500
            'secondary-400' => 'border-secondary-400',    // Bordure de couleur secondaire 400
            'secondary-300' => 'border-secondary-300',    // Bordure de couleur secondaire 300
            'secondary-200' => 'bg-secondary-200',        // Bordure de couleur secondaire 200
            'secondary-100' => 'border-secondary-100',    // Bordure de couleur secondaire 100
            'secondary-50' => 'border-secondary-50',      // Bordure de couleur secondaire 50
            'secondary-10' => 'border-secondary-10',      // Bordure de couleur secondaire 10
            'deep-900' => 'border-deep-900',              // Bordure de couleur profonde 900
            'deep-800' => 'border-deep-800',              // Bordure de couleur profonde 800
            'deep-700' => 'border-deep-700',              // Bordure de couleur profonde 700
            'deep-600' => 'border-deep-600',              // Bordure de couleur profonde 600
            'deep-500' => 'border-deep-500',              // Bordure de couleur profonde 500
            'deep-400' => 'border-deep-400',              // Bordure de couleur profonde 400
            'deep-300' => 'border-deep-300',              // Bordure de couleur profonde 300
            'deep-100' => 'border-deep-100',              // Bordure de couleur profonde 100
            'deep-50' => 'border-deep-50',                // Bordure de couleur profonde 50
            'deep-10' => 'border-deep-10 text-deep-800',  // Bordure de couleur profonde 10 avec texte profond 800
            'deep-05' => 'border-deep-05',                // Bordure de couleur profonde 05
            'white' => 'border-white',                    // Bordure de couleur blanche
            'green-700' => 'border-green-700',            // Bordure de couleur verte 700
            'green-600' => 'border-green-600',            // Bordure de couleur verte 600
            'green-500' => 'border-green-500',            // Bordure de couleur verte 500
            'green-100' => 'border-green-100',            // Bordure de couleur verte 100
            'green-50' => 'border-green-50',              // Bordure de couleur verte 50
            'yellow-800' => 'border-yellow-800',          // Bordure de couleur jaune 800
            'yellow-700' => 'border-yellow-700',          // Bordure de couleur jaune 700
            'yellow-500' => 'border-yellow-500',          // Bordure de couleur jaune 500
            'yellow-100' => 'border-yellow-100',          // Bordure de couleur jaune 100
            'yellow-50' => 'border-yellow-50',            // Bordure de couleur jaune 50
            'red-700' => 'border-red-700',                // Bordure de couleur rouge 700
            'red-600' => 'border-red-600',                // Bordure de couleur rouge 600
            'red-500' => 'border-red-500',                // Bordure de couleur rouge 500
            'red-400' => 'border-red-400',                // Bordure de couleur rouge 400
            'red-100' => 'border-red-100',                // Bordure de couleur rouge 100
            'red-50' => 'border-red-50',                  // Bordure de couleur rouge 50
            'foreground' => 'border-foreground',          // Bordure de couleur premier plan
            'background' => 'border-background',          // Bordure de couleur arrière-plan
            'var:preset|color|white' => 'border-white',   // Bordure avec la couleur de variable prédéfinie 'white'
            'var:preset|color|deep-10' => 'border-deep-10',  // Bordure avec la couleur de variable prédéfinie 'deep-10'
            'var:preset|color|primary-500' => 'border-primary-500', // Bordure avec la couleur de variable prédéfinie 'primary-500'
            'var:preset|color|primary-950' => 'border-primary-950', // Bordure avec la couleur de variable prédéfinie 'primary-950'
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérification que la propriété '$borderColor' n'est pas vide et que la valeur spécifiée existe dans le tableau des classes.
        if (
            !empty($this->borderColor) && // Vérifie que la propriété '$borderColor' n'est pas une chaîne vide.
            array_key_exists($this->borderColor, $borderColorClasses) // Vérifie si la couleur spécifiée existe dans le tableau des classes CSS.
        ) {
            // Si la couleur est valide, on assigne la classe CSS correspondante à la variable '$className'.
            $className = $borderColorClasses[$this->borderColor];
        }

        // Retourne la classe CSS correspondant à la couleur de la bordure, ou une chaîne vide si la couleur est invalide.
        return $className;
    }
}
