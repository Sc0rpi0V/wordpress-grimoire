<?php

// Déclaration de l'espace de noms 'Decorators', ce qui signifie que cette classe fait partie de cet espace de noms.
namespace Sc0rpi0V\Decorators;

// Définition de la classe 'BlockGapDecorator' qui implémente l'interface 'StyleDecorator'.
// Cette classe permet d'ajouter une classe CSS correspondant à un écart de bloc (gap) spécifique.
class BlockGapDecorator implements StyleDecorator
{
    // Déclaration de la propriété privée '$blockGap', initialisée à une chaîne vide.
    // Cette propriété va stocker l'écart de bloc (gap) souhaité, en fonction d'une valeur passée au constructeur.
    private string $blockGap = '';

    // Constructeur de la classe qui permet d'initialiser la propriété '$blockGap'.
    // Le constructeur prend un argument de type string représentant l'écart de bloc souhaité.
    public function __construct(string $blockGap)
    {
        // Assigne la valeur du paramètre '$blockGap' à la propriété '$blockGap' de la classe.
        $this->blockGap = $blockGap;
    }

    // Méthode publique qui retourne une chaîne de caractères représentant les classes CSS à appliquer.
    // Ces classes sont basées sur l'écart de bloc choisi.
    public function getClassName(): string
    {
        // Tableau associatif contenant les différentes classes CSS correspondant aux valeurs d'écart de bloc.
        // Chaque clé correspond à une valeur de gap et la valeur associée est une chaîne de classes CSS correspondantes.
        $blockGapClasses = [
            'var:preset|spacing|none' => 'gap-0',        // Pas d'écart.
            'var:preset|spacing|2xs' => 'gap-2xs',       // Très petit écart.
            'var:preset|spacing|xs' => 'gap-xs',         // Petit écart.
            'var:preset|spacing|s' => 'gap-s',           // Écart moyen petit.
            'var:preset|spacing|m' => 'gap-m',           // Écart moyen.
            'var:preset|spacing|l' => 'gap-l',           // Écart moyen grand.
            'var:preset|spacing|xl' => 'gap-xl',         // Grand écart.
            'var:preset|spacing|2xl' => 'gap-2xl',       // Très grand écart.
            'var:preset|spacing|3xl' => 'gap-3xl',       // Écart très large.
            'var:preset|spacing|4xl' => 'gap-4xl',       // Écart extrêmement large.
            'var:preset|spacing|5xl' => 'gap-5xl',       // Écart maximal.
        ];

        // Variable pour stocker le nom de la classe CSS à retourner.
        $className = '';

        // Vérification que la propriété '$blockGap' n'est pas vide et que la valeur spécifiée existe dans le tableau '$blockGapClasses'.
        if (
            !empty($this->blockGap) && // Vérifie que '$blockGap' n'est pas une chaîne vide.
            array_key_exists($this->blockGap, $blockGapClasses) // Vérifie si la valeur de '$blockGap' existe dans le tableau des classes.
        ) {
            // Si l'écart de bloc est valide, récupère la classe CSS correspondante et l'assigne à '$className'.
            $className = $blockGapClasses[$this->blockGap];
        }

        // Retourne la chaîne de classes CSS qui correspond à l'écart de bloc souhaité.
        return $className;
    }
}
