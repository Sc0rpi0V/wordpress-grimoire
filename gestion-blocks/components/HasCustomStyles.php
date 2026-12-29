<?php

namespace Sc0rpi0V\Components;

trait HasCustomStyles
{
    // Propriété privée pour stocker les styles personnalisés sous forme de tableau associatif
    private array $styles = [];

    /**
     * Méthode pour ajouter un style personnalisé.
     *
     * Cette méthode permet d'ajouter un style CSS sous forme de propriété et de valeur. Si la propriété existe déjà,
     * sa valeur est mise à jour.
     *
     * @param string $property Le nom de la propriété CSS (par exemple, 'color').
     * @param string $value La valeur associée à la propriété CSS (par exemple, 'red').
     * @return static L'instance actuelle de l'objet, pour permettre la chaîne de méthodes.
     */
    public function addStyles(string $property, string $value): static
    {
        // Ajoute ou met à jour la propriété CSS dans le tableau des styles
        $this->styles[$property] = $value;

        // Retourne l'instance actuelle pour permettre l'enchaînement des appels de méthode
        return $this;
    }

    /**
     * Méthode pour récupérer tous les styles sous forme de chaîne CSS.
     *
     * Cette méthode génère une chaîne de caractères qui contient tous les styles sous la forme
     * d'un attribut `style` HTML, prêt à être utilisé dans un élément HTML.
     *
     * @return string La chaîne CSS générée.
     */
    public function getStyles(): string
    {
        // Initialise une variable vide pour construire la chaîne de styles
        $styleString = '';

        // Parcourt le tableau des styles et les concatène sous forme de chaîne CSS
        foreach ($this->styles as $property => $value) {
            $styleString .= $property . ': ' . $value . '; ';
        }

        // Retourne la chaîne de styles après avoir supprimé les espaces superflus à la fin
        return rtrim($styleString);
    }
}
