<?php

// Déclaration de l'espace de noms 'Decorators', ce qui signifie que cette classe fait partie de cet espace de noms.
namespace Sc0rpi0V\Decorators;

// Définition de la classe 'BackgroundColorDecorator' qui implémente l'interface 'StyleDecorator'.
// Cette classe est utilisée pour appliquer une couleur de fond spécifique à un élément HTML.
class BackgroundColorDecorator implements StyleDecorator
{
    // Déclaration de la propriété privée '$backgroundColor', initialisée à une chaîne vide.
    // Cette propriété va stocker la couleur de fond souhaitée pour l'élément.
    private string $backgroundColor = '';

    // Constructeur de la classe qui permet d'initialiser la propriété '$backgroundColor'.
    // Le constructeur prend un argument de type string, représentant la couleur de fond souhaitée.
    public function __construct(string $backgroundColor)
    {
        // Assigne la valeur du paramètre '$backgroundColor' à la propriété '$backgroundColor' de la classe.
        $this->backgroundColor = $backgroundColor;
    }

    // Méthode publique qui retourne une chaîne de caractères représentant les classes CSS à appliquer.
    // Ces classes sont basées sur la couleur de fond choisie.
    public function getClassName(): string
    {
        // Tableau associatif contenant les différentes classes CSS en fonction de la couleur de fond choisie.
        // Chaque clé correspond à une couleur et la valeur est une chaîne de classes CSS correspondantes.
        $backgroundColorClasses = [
            'transparent' => 'bg-transparent', // Transparent.
            'primary-950' => 'bg-primary-950 text-white', // Couleur primaire la plus foncée.
            'primary-900' => 'bg-primary-900 text-white', // Couleur primaire très foncée.
            'primary-800' => 'bg-primary-800 text-white', // Couleur primaire foncée.
            'primary-700' => 'bg-primary-700 text-white', // Couleur primaire moyenne.
            'primary-600' => 'bg-primary-600 text-white', // Couleur primaire claire.
            'primary-500' => 'bg-primary-500 text-white', // Couleur primaire plus claire.
            'primary-400' => 'bg-primary-400', // Couleur primaire encore plus claire.
            'primary-300' => 'bg-primary-300', // Couleur primaire claire.
            'primary-200' => 'bg-primary-200', // Couleur primaire très claire.
            'primary-100' => 'bg-primary-100', // Couleur primaire très claire.
            'primary-50' => 'bg-primary-50', // Couleur primaire extrêmement claire.
            'secondary-600' => 'bg-secondary-600', // Couleur secondaire foncée.
            'secondary-500' => 'bg-secondary-500', // Couleur secondaire claire.
            'secondary-400' => 'bg-secondary-400', // Couleur secondaire.
            'secondary-300' => 'bg-secondary-300', // Couleur secondaire.
            'secondary-200' => 'bg-secondary-200', // Couleur secondaire claire.
            'secondary-100' => 'bg-secondary-100', // Couleur secondaire très claire.
            'secondary-50' => 'bg-secondary-50', // Couleur secondaire extrêmement claire.
            'secondary-10' => 'bg-secondary-10', // Couleur secondaire très pâle.
            'deep-900' => 'bg-deep-900', // Couleur profonde foncée.
            'deep-800' => 'bg-deep-800', // Couleur profonde très foncée.
            'deep-700' => 'bg-deep-700', // Couleur profonde foncée.
            'deep-600' => 'bg-deep-600', // Couleur profonde claire.
            'deep-500' => 'bg-deep-500', // Couleur profonde.
            'deep-400' => 'bg-deep-400', // Couleur profonde plus claire.
            'deep-300' => 'bg-deep-300', // Couleur profonde claire.
            'deep-100' => 'bg-deep-100', // Couleur profonde très claire.
            'deep-50' => 'bg-deep-50', // Couleur profonde extrêmement claire.
            'deep-10' => 'bg-deep-10 text-deep-800', // Couleur très pâle, texte foncé.
            'deep-05' => 'bg-deep-05', // Couleur presque blanche.
            'white' => 'bg-white', // Fond blanc.
            'green-700' => 'bg-green-700', // Couleur verte foncée.
            'green-600' => 'bg-green-600', // Couleur verte.
            'green-500' => 'bg-green-500', // Couleur verte claire.
            'green-100' => 'bg-green-100', // Couleur verte très claire.
            'green-50' => 'bg-green-50', // Couleur verte extrêmement claire.
            'yellow-800' => 'bg-yellow-800', // Couleur jaune foncée.
            'yellow-700' => 'bg-yellow-700', // Couleur jaune.
            'yellow-500' => 'bg-yellow-500', // Couleur jaune claire.
            'yellow-100' => 'bg-yellow-100', // Couleur jaune très claire.
            'yellow-50' => 'bg-yellow-50', // Couleur jaune extrêmement claire.
            'red-700' => 'bg-red-700', // Couleur rouge foncée.
            'red-600' => 'bg-red-600', // Couleur rouge.
            'red-500' => 'bg-red-500', // Couleur rouge claire.
            'red-400' => 'bg-red-400', // Couleur rouge.
            'red-100' => 'bg-red-100', // Couleur rouge très claire.
            'red-50' => 'bg-red-50', // Couleur rouge extrêmement claire.
            'foreground' => 'bg-foreground', // Couleur d'arrière-plan de premier plan.
            'background' => 'bg-background', // Couleur d'arrière-plan générale.
        ];

        // Variable pour stocker le nom de la classe qui sera retourné.
        $className = '';

        // Vérification que la propriété '$backgroundColor' n'est pas vide et que la couleur spécifiée existe dans le tableau '$backgroundColorClasses'.
        if (
            !empty($this->backgroundColor) && // Vérifie que '$backgroundColor' n'est pas une chaîne vide.
            array_key_exists($this->backgroundColor, $backgroundColorClasses) // Vérifie si la valeur de '$backgroundColor' existe comme clé dans le tableau.
        ) {
            // Si la couleur de fond est valide, récupère la classe CSS correspondante et l'assigne à '$className'.
            $className = $backgroundColorClasses[$this->backgroundColor];
            
            // Ajoute deux classes supplémentaires pour indiquer qu'il y a une couleur de fond et que celle-ci est appliquée.
            $className .= ' has-background-color';
            $className .= ' has-background';
        }

        // Retourne la chaîne de classes CSS qui correspond à la couleur de fond choisie.
        return $className;
    }
}
