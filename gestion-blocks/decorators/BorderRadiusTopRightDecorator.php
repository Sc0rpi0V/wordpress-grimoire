<?php

// Déclaration de l'espace de noms 'Decorators' pour organiser les classes décorateurs.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderRadiusTopRightDecorator' implémente l'interface 'StyleDecorator'.
// Cette classe permet de définir le rayon de bordure du coin supérieur droit d'un élément en ajoutant une classe CSS correspondante.
class BorderRadiusTopRightDecorator implements StyleDecorator
{
    // Propriété privée '$borderRadius' de type string qui représente le rayon de bordure.
    private string $borderRadius = '';

    // Le constructeur prend un argument de type string qui définit le rayon de la bordure du coin supérieur droit (ex : 'small', 'medium', '16px').
    // Cette valeur est utilisée pour initialiser la propriété '$borderRadius' de la classe.
    public function __construct(string $borderRadius)
    {
        // Affecte la valeur du rayon de bordure passé en paramètre à la propriété '$borderRadius'.
        $this->borderRadius = $borderRadius;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant au rayon de bordure du coin supérieur droit.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de rayon de bordure possible pour le coin supérieur droit à la classe CSS correspondante.
        $borderRadiusClasses = [
            'none' => 'rounded-tr-none',    // Aucune bordure arrondie pour le coin supérieur droit
            'small' => 'rounded-tr-sm',     // Rayon de bordure petit pour le coin supérieur droit
            'medium' => 'rounded-tr-md',    // Rayon de bordure moyen pour le coin supérieur droit
            'large' => 'rounded-tr-lg',     // Rayon de bordure grand pour le coin supérieur droit
            'full' => 'rounded-tr-full',    // Rayon de bordure complet (circulaire) pour le coin supérieur droit
            'xl' => 'rounded-tr-xl',        // Rayon de bordure extra large pour le coin supérieur droit
            '4px' => 'rounded-tr-xs',       // Rayon de bordure de 4px pour le coin supérieur droit
            '8px' => 'rounded-tr-sm',       // Rayon de bordure de 8px pour le coin supérieur droit
            '16px' => 'rounded-tr-md',      // Rayon de bordure de 16px pour le coin supérieur droit
            '24px' => 'rounded-tr-lg',      // Rayon de bordure de 24px pour le coin supérieur droit
            '32px' => 'rounded-tr-xl',      // Rayon de bordure de 32px pour le coin supérieur droit
            'media' => 'rounded-tr-media',  // Classe pour des valeurs personnalisées ou des médias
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

        // Retourne la classe CSS correspondant au rayon de bordure du coin supérieur droit, ou une chaîne vide si la valeur est invalide.
        return $className;
    }
}
