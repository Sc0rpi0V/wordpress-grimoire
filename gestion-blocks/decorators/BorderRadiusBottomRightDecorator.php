<?php

// Déclaration de l'espace de noms 'Decorators' pour organiser le code dans un espace spécifique.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderRadiusBottomRightDecorator' implémente l'interface 'StyleDecorator'.
// Cette classe permet de définir le rayon de la bordure en bas à droite d'un élément en ajoutant une classe CSS.
class BorderRadiusBottomRightDecorator implements StyleDecorator
{
    // Propriété privée '$borderRadius' de type string qui représente le rayon de la bordure en bas à droite.
    private string $borderRadius = '';

    // Le constructeur prend un argument de type string représentant le rayon de la bordure (par exemple, 'small', 'medium', '16px').
    // Cette valeur est utilisée pour initialiser la propriété '$borderRadius' de la classe.
    public function __construct(string $borderRadius)
    {
        // L'argument '$borderRadius' est assigné à la propriété '$borderRadius' pour définir le rayon de la bordure.
        $this->borderRadius = $borderRadius;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant au rayon de la bordure en bas à droite.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de rayon de bordure possible à la classe CSS correspondante.
        $borderRadiusClasses = [
            'none' => 'rounded-br-none',  // Aucune bordure arrondie en bas à droite
            'small' => 'rounded-br-sm',   // Rayon de bordure "small" en bas à droite
            'medium' => 'rounded-br-md',  // Rayon de bordure "medium" en bas à droite
            'large' => 'rounded-br-lg',   // Rayon de bordure "large" en bas à droite
            'full' => 'rounded-br-full',  // Rayon de bordure complet (circulaire) en bas à droite
            'xl' => 'rounded-br-xl',      // Rayon de bordure "extra large" en bas à droite
            '4px' => 'rounded-br-xs',     // Rayon de bordure de 4px en bas à droite
            '8px' => 'rounded-br-sm',     // Rayon de bordure de 8px en bas à droite
            '16px' => 'rounded-br-md',    // Rayon de bordure de 16px en bas à droite
            '24px' => 'rounded-br-lg',    // Rayon de bordure de 24px en bas à droite
            '32px' => 'rounded-br-xl',    // Rayon de bordure de 32px en bas à droite
            'media' => 'rounded-br-media',// Classe spéciale pour des valeurs personnalisées ou des médias
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Applique le rayon de bordure en bas à droite si la propriété '$borderRadius' est valide et existe dans le tableau des classes CSS.
        if (
            !empty($this->borderRadius) && // Vérifie que la propriété '$borderRadius' n'est pas vide.
            array_key_exists($this->borderRadius, $borderRadiusClasses) // Vérifie si la valeur spécifiée existe dans le tableau des classes CSS.
        ) {
            // Si la valeur est valide, on assigne la classe CSS correspondante à la variable '$className'.
            $className = $borderRadiusClasses[$this->borderRadius];
        }

        // Retourne la classe CSS correspondant au rayon de bordure en bas à droite, ou une chaîne vide si la valeur est invalide.
        return $className;
    }
}
