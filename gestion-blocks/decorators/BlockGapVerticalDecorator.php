<?php

// Déclaration de l'espace de noms 'Decorators', ce qui signifie que cette classe fait partie de cet espace de noms.
namespace Sc0rpi0V\Decorators;

// Définition de la classe 'BlockGapVerticalDecorator' qui implémente l'interface 'StyleDecorator'.
// Cette classe permet d'ajouter une classe CSS correspondant à un écart vertical (gap vertical) spécifique.
class BlockGapVerticalDecorator implements StyleDecorator
{
    // Déclaration de la propriété privée '$blockGapVertical', initialisée à une chaîne vide.
    // Cette propriété va stocker l'écart vertical (gap vertical) souhaité, en fonction d'une valeur passée au constructeur.
    private string $blockGapVertical = '';

    // Constructeur de la classe qui permet d'initialiser la propriété '$blockGapVertical'.
    // Le constructeur prend un argument de type string représentant l'écart vertical souhaité.
    public function __construct(string $blockGapVertical)
    {
        // Assigne la valeur du paramètre '$blockGapVertical' à la propriété '$blockGapVertical' de la classe.
        $this->blockGapVertical = $blockGapVertical;
    }

    // Méthode publique qui retourne une chaîne de caractères représentant les classes CSS à appliquer.
    // Ces classes sont basées sur l'écart vertical choisi.
    public function getClassName(): string
    {
        // Tableau associatif contenant les différentes classes CSS correspondant aux valeurs d'écart vertical.
        // Chaque clé correspond à une valeur de gap vertical et la valeur associée est une chaîne de classes CSS correspondantes.
        $blockGapVerticalClasses = [
            'var:preset|spacing|2xs' => 'gap-y-2',     // Très petit écart vertical.
            'var:preset|spacing|xs' => 'gap-y-4',       // Petit écart vertical.
            'var:preset|spacing|s' => 'gap-y-6',        // Écart vertical moyen petit.
            'var:preset|spacing|m' => 'gap-y-8',        // Écart vertical moyen.
            'var:preset|spacing|l' => 'gap-y-10',       // Écart vertical moyen grand.
            'var:preset|spacing|xl' => 'gap-y-16',      // Grand écart vertical.
            'var:preset|spacing|2xl' => 'gap-y-20',     // Très grand écart vertical.
            'var:preset|spacing|3xl' => 'gap-y-32',     // Écart vertical très large.
            'var:preset|spacing|4xl' => 'gap-y-40',     // Écart vertical extrêmement large.
            'var:preset|spacing|5xl' => 'gap-y-48',     // Écart vertical maximal.
        ];

        // Variable pour stocker le nom de la classe CSS à retourner.
        $className = '';

        // Vérification que la propriété '$blockGapVertical' n'est pas vide et que la valeur spécifiée existe dans le tableau '$blockGapVerticalClasses'.
        if (
            !empty($this->blockGapVertical) && // Vérifie que '$blockGapVertical' n'est pas une chaîne vide.
            array_key_exists($this->blockGapVertical, $blockGapVerticalClasses) // Vérifie si la valeur de '$blockGapVertical' existe dans le tableau des classes.
        ) {
            // Si l'écart vertical est valide, récupère la classe CSS correspondante et l'assigne à '$className'.
            $className = $blockGapVerticalClasses[$this->blockGapVertical];
        }

        // Retourne la chaîne de classes CSS qui correspond à l'écart vertical souhaité.
        return $className;
    }
}
