<?php

// Déclaration de l'espace de noms 'Decorators' pour organiser les classes décorateurs.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderRadiusDecorator' implémente l'interface 'StyleDecorator'.
// Cette classe permet de définir le rayon de bordure (arrondi) d'un élément en ajoutant une classe CSS correspondante.
class BorderRadiusDecorator implements StyleDecorator
{
    // Propriété privée '$borderRadius' de type string qui représente le rayon de bordure.
    private string $borderRadius = '';

    // Le constructeur prend un argument de type string qui définit le rayon de la bordure (ex : 'small', 'medium', '16px').
    // Cette valeur est utilisée pour initialiser la propriété '$borderRadius' de la classe.
    public function __construct(string $borderRadius)
    {
        // Affecte la valeur du rayon de bordure passé en paramètre à la propriété '$borderRadius'.
        $this->borderRadius = $borderRadius;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant au rayon de bordure.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de rayon de bordure possible à la classe CSS correspondante.
        $borderRadiusClasses = [
            'none' => 'rounded-none',    // Aucune bordure arrondie
            'xsmall' => 'rounded-xs',    // Rayon de bordure extra petit
            'small' => 'rounded-sm',     // Rayon de bordure petit
            'medium' => 'rounded-md',    // Rayon de bordure moyen
            'large' => 'rounded-lg',     // Rayon de bordure grand
            'full' => 'rounded-full',    // Rayon de bordure complet (circulaire)
            'xl' => 'rounded-xl',        // Rayon de bordure extra large
            '4px' => 'rounded-xs',       // Rayon de bordure de 4px
            '8px' => 'rounded-sm',       // Rayon de bordure de 8px
            '16px' => 'rounded-md',      // Rayon de bordure de 16px
            '24px' => 'rounded-lg',      // Rayon de bordure de 24px
            '32px' => 'rounded-xl',      // Rayon de bordure de 32px
            'media' => 'rounded-media',  // Classe pour des valeurs personnalisées ou des médias
        ];

        // Variable pour stocker la classe CSS à retourner.
        $className = '';

        // Vérifie si la propriété '$borderRadius' n'est pas vide et si elle existe dans le tableau des classes CSS.
        if (
            !empty($this->borderRadius) && // Vérifie que la propriété '$borderRadius' n'est pas vide.
            array_key_exists($this->borderRadius, $borderRadiusClasses) // Vérifie si la valeur est une clé valide dans le tableau des classes CSS.
        ) {
            // Si la valeur est valide, on assigne la classe CSS correspondante à la variable '$className'.
            $className = $borderRadiusClasses[$this->borderRadius];
        }

        // Retourne la classe CSS correspondant au rayon de bordure, ou une chaîne vide si la valeur est invalide.
        return $className;
    }
}
