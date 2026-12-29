<?php

// Déclaration de l'espace de noms 'Decorators', ce qui signifie que cette classe fait partie de cet espace de noms.
namespace Sc0rpi0V\Decorators;

// Définition de la classe 'BlockGapHorizontalDecorator' qui implémente l'interface 'StyleDecorator'.
// Cette classe permet d'ajouter une classe CSS correspondant à un écart horizontal (gap horizontal) spécifique.
class BlockGapHorizontalDecorator implements StyleDecorator
{
    // Déclaration de la propriété privée '$blockGapHorizontal', initialisée à une chaîne vide.
    // Cette propriété va stocker l'écart horizontal (gap horizontal) souhaité, en fonction d'une valeur passée au constructeur.
    private string $blockGapHorizontal = '';

    // Constructeur de la classe qui permet d'initialiser la propriété '$blockGapHorizontal'.
    // Le constructeur prend un argument de type string représentant l'écart horizontal souhaité.
    public function __construct(string $blockGapHorizontal)
    {
        // Assigne la valeur du paramètre '$blockGapHorizontal' à la propriété '$blockGapHorizontal' de la classe.
        $this->blockGapHorizontal = $blockGapHorizontal;
    }

    // Méthode publique qui retourne une chaîne de caractères représentant les classes CSS à appliquer.
    // Ces classes sont basées sur l'écart horizontal choisi.
    public function getClassName(): string
    {
        // Tableau associatif contenant les différentes classes CSS correspondant aux valeurs d'écart horizontal.
        // Chaque clé correspond à une valeur de gap horizontal et la valeur associée est une chaîne de classes CSS correspondantes.
        $blockGapHorizontalClasses = [
            'var:preset|spacing|2xs' => 'gap-x-2',     // Très petit écart horizontal.
            'var:preset|spacing|xs' => 'gap-x-4',       // Petit écart horizontal.
            'var:preset|spacing|s' => 'gap-x-6',        // Écart horizontal moyen petit.
            'var:preset|spacing|m' => 'gap-x-8',        // Écart horizontal moyen.
            'var:preset|spacing|l' => 'gap-x-10',       // Écart horizontal moyen grand.
            'var:preset|spacing|xl' => 'gap-x-16',      // Grand écart horizontal.
            'var:preset|spacing|2xl' => 'gap-x-20',     // Très grand écart horizontal.
            'var:preset|spacing|3xl' => 'gap-x-32',     // Écart horizontal très large.
            'var:preset|spacing|4xl' => 'gap-x-40',     // Écart horizontal extrêmement large.
            'var:preset|spacing|5xl' => 'gap-x-48',     // Écart horizontal maximal.
        ];

        // Variable pour stocker le nom de la classe CSS à retourner.
        $className = '';

        // Vérification que la propriété '$blockGapHorizontal' n'est pas vide et que la valeur spécifiée existe dans le tableau '$blockGapHorizontalClasses'.
        if (
            !empty($this->blockGapHorizontal) && // Vérifie que '$blockGapHorizontal' n'est pas une chaîne vide.
            array_key_exists($this->blockGapHorizontal, $blockGapHorizontalClasses) // Vérifie si la valeur de '$blockGapHorizontal' existe dans le tableau des classes.
        ) {
            // Si l'écart horizontal est valide, récupère la classe CSS correspondante et l'assigne à '$className'.
            $className = $blockGapHorizontalClasses[$this->blockGapHorizontal];
        }

        // Retourne la chaîne de classes CSS qui correspond à l'écart horizontal souhaité.
        return $className;
    }
}
