<?php

// Déclaration de l'espace de noms 'Decorators', ce qui signifie que cette classe fait partie de cet espace de noms.
namespace Sc0rpi0V\Decorators;

// Définition de la classe 'AlignDecorator' qui implémente l'interface 'StyleDecorator'.
// Cette classe est utilisée pour appliquer un style d'alignement spécifique à un élément HTML.
class AlignDecorator implements StyleDecorator
{
    // Déclaration de la propriété privée '$alignment', initialisée à 'default'.
    // Cette propriété va stocker l'alignement sélectionné (par exemple 'default', 'wide', 'full').
    private string $alignment = 'default';

    // Constructeur de la classe qui permet d'initialiser la propriété '$alignment'.
    // Le constructeur prend un argument de type string, représentant l'alignement souhaité.
    public function __construct(string $alignment)
    {
        // Assigne la valeur du paramètre '$alignment' à la propriété '$alignment' de la classe.
        $this->alignment = $alignment;
    }

    // Méthode publique qui retourne une chaîne de caractères représentant les classes CSS à appliquer.
    // Ces classes sont basées sur l'alignement choisi.
    public function getClassName(): string
    {
        // Tableau associatif contenant les différentes classes CSS en fonction de l'alignement choisi.
        // Chaque clé correspond à un alignement et la valeur est une chaîne de classes CSS correspondantes.
        $alignmentClasses = [
            'default' => 'aligndefault max-w-default mx-auto', // Alignement par défaut.
            'wide' => 'alignwide max-w-wide mx-auto', // Alignement large.
            'full' => 'alignfull max-w-none w-full mx-0', // Alignement complet.
        ];

        // Variable pour stocker le nom de la classe qui sera retourné.
        $className = '';

        // Vérification que la propriété '$alignment' n'est pas vide et que l'alignement spécifié existe dans le tableau '$alignmentClasses'.
        if (
            !empty($this->alignment) && // Vérifie que '$alignment' n'est pas une chaîne vide.
            array_key_exists($this->alignment, $alignmentClasses) // Vérifie si la valeur de '$alignment' existe comme clé dans le tableau.
        ) {
            // Si l'alignement est valide, récupère la classe CSS correspondante et l'assigne à '$className'.
            $className = $alignmentClasses[$this->alignment];
        }

        // Retourne la chaîne de classes CSS qui correspond à l'alignement choisi.
        return $className;
    }
}
