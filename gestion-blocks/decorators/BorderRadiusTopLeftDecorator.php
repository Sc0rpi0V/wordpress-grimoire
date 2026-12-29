<?php

// Déclaration de l'espace de noms 'Decorators' pour organiser les classes décorateurs.
namespace Sc0rpi0V\Decorators;

// La classe 'BorderRadiusTopLeftDecorator' implémente l'interface 'StyleDecorator'.
// Cette classe permet de définir le rayon de bordure du coin supérieur gauche d'un élément en ajoutant une classe CSS correspondante.
class BorderRadiusTopLeftDecorator implements StyleDecorator
{
    // Propriété privée '$borderRadius' de type string qui représente le rayon de bordure.
    private string $borderRadius = '';

    // Le constructeur prend un argument de type string qui définit le rayon de la bordure du coin supérieur gauche (ex : 'small', 'medium', '16px').
    // Cette valeur est utilisée pour initialiser la propriété '$borderRadius' de la classe.
    public function __construct(string $borderRadius)
    {
        // Affecte la valeur du rayon de bordure passé en paramètre à la propriété '$borderRadius'.
        $this->borderRadius = $borderRadius;
    }

    // La méthode 'getClassName' retourne la classe CSS correspondant au rayon de bordure du coin supérieur gauche.
    public function getClassName(): string
    {
        // Tableau associatif qui mappe chaque valeur de rayon de bordure possible pour le coin supérieur gauche à la classe CSS correspondante.
        $borderRadiusClasses = [
            'none' => 'rounded-tl-none',    // Aucune bordure arrondie pour le coin supérieur gauche
            'small' => 'rounded-tl-sm',     // Rayon de bordure petit pour le coin supérieur gauche
            'medium' => 'rounded-tl-md',    // Rayon de bordure moyen pour le coin supérieur gauche
            'large' => 'rounded-tl-lg',     // Rayon de bordure grand pour le coin supérieur gauche
            'full' => 'rounded-tl-full',    // Rayon de bordure complet (circulaire) pour le coin supérieur gauche
            'xl' => 'rounded-tl-xl',        // Rayon de bordure extra large pour le coin supérieur gauche
            '4px' => 'rounded-tl-xs',       // Rayon de bordure de 4px pour le coin supérieur gauche
            '8px' => 'rounded-tl-sm',       // Rayon de bordure de 8px pour le coin supérieur gauche
            '16px' => 'rounded-tl-md',      // Rayon de bordure de 16px pour le coin supérieur gauche
            '24px' => 'rounded-tl-lg',      // Rayon de bordure de 24px pour le coin supérieur gauche
            '32px' => 'rounded-tl-xl',      // Rayon de bordure de 32px pour le coin supérieur gauche
            'media' => 'rounded-tl-media',  // Classe pour des valeurs personnalisées ou des médias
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

        // Retourne la classe CSS correspondant au rayon de bordure du coin supérieur gauche, ou une chaîne vide si la valeur est invalide.
        return $className;
    }
}
