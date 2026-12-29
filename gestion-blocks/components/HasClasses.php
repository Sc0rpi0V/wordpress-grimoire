<?php

namespace Sc0rpi0V\Components;

trait HasClasses
{
    // Propriété privée pour stocker les classes CSS sous forme de tableau
    private array $classes = [];

    /**
     * Méthode pour ajouter une ou plusieurs classes CSS.
     * 
     * Cette méthode accepte une chaîne de caractères contenant des classes séparées par des espaces, 
     * et les ajoute à la liste des classes si elles ne sont pas déjà présentes.
     *
     * @param string $classnames Les classes CSS à ajouter.
     * @return static L'instance actuelle de l'objet, pour permettre la chaîne de méthodes.
     */
    public function addClass(string $classnames): static
    {
        // Convertit la chaîne de classes en tableau
        $arrayClassnames = $this->convertClassesToArray($classnames);

        // Ajoute chaque classe à la liste des classes, si elle n'existe pas déjà
        foreach ($arrayClassnames as $classname) {
            if (!$this->hasClass($classname)) {
                $this->classes[] = $classname;
            }
        }

        // Retourne l'instance actuelle pour permettre l'enchaînement des appels de méthode
        return $this;
    }

    /**
     * Méthode pour récupérer toutes les classes CSS.
     * 
     * @return array Un tableau contenant toutes les classes CSS.
     */
    public function getClasses(): array
    {
        return $this->classes;
    }

    /**
     * Méthode pour supprimer une classe CSS.
     * 
     * Si la classe existe, elle est retirée de la liste des classes.
     *
     * @param string $classnameToRemove La classe CSS à supprimer.
     * @return static L'instance actuelle de l'objet, pour permettre la chaîne de méthodes.
     */
    public function removeClass(string $classnameToRemove): static
    {
        // Si la classe existe, la retire de la liste des classes
        if ($this->hasClass($classnameToRemove)) {
            $this->classes = array_filter($this->classes, function ($classname) use ($classnameToRemove) {
                return $classname !== $classnameToRemove;
            });
        }

        // Retourne l'instance actuelle pour permettre l'enchaînement des appels de méthode
        return $this;
    }

    /**
     * Méthode pour vérifier si une classe CSS est présente.
     *
     * @param string $classname La classe CSS à vérifier.
     * @return bool True si la classe existe, sinon False.
     */
    public function hasClass(string $classname): bool
    {
        return in_array($classname, $this->getClasses());
    }

    /**
     * Méthode pour convertir un tableau de classes en une chaîne de caractères séparée par des espaces.
     * 
     * @param array $classes Le tableau des classes à convertir.
     * @return string La chaîne de caractères représentant les classes.
     */
    public function convertClassesToString(array $classes): string
    {
        return join(' ', $classes);
    }

    /**
     * Méthode pour convertir une chaîne de classes CSS en tableau.
     * 
     * @param string $classes La chaîne de classes séparées par des espaces.
     * @return array Le tableau des classes CSS.
     */
    public function convertClassesToArray(string $classes): array
    {
        return explode(' ', $classes);
    }

    /**
     * Méthode pour effacer toutes les classes CSS.
     * 
     * @return static L'instance actuelle de l'objet, pour permettre la chaîne de méthodes.
     */
    public function clearClasses(): static
    {
        // Réinitialise la liste des classes en un tableau vide
        $this->classes = [];

        // Retourne l'instance actuelle pour permettre l'enchaînement des appels de méthode
        return $this;
    }
}
