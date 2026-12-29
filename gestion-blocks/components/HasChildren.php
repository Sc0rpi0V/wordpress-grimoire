<?php

namespace Sc0rpi0V\Components;

trait HasChildren
{
    // Propriété privée qui stocke les éléments enfants sous forme de tableau
    private array $children = [];

    /**
     * Méthode pour ajouter un enfant (élément HTML) à la liste des enfants.
     *
     * @param string $html Le code HTML de l'enfant à ajouter.
     * @return static L'instance actuelle de l'objet, pour permettre la chaîne de méthodes.
     */
    public function addChild(string $html): static
    {
        // Ajoute le code HTML de l'enfant dans le tableau $children
        $this->children[] = $html;

        // Retourne l'instance actuelle pour permettre l'enchaînement des appels de méthode
        return $this;
    }

    /**
     * Méthode pour effacer tous les enfants.
     * 
     * @return static L'instance actuelle de l'objet, pour permettre la chaîne de méthodes.
     */
    public function clearChildren(): static
    {
        // Réinitialise le tableau $children en le vidant
        $this->children = [];

        // Retourne l'instance actuelle pour permettre l'enchaînement des appels de méthode
        return $this;
    }

    /**
     * Méthode pour récupérer tous les enfants sous forme de tableau.
     * 
     * @return array Un tableau contenant tous les éléments HTML des enfants.
     */
    public function getChildren(): array
    {
        // Retourne le tableau des enfants
        return $this->children;
    }
}
