<?php

namespace Sc0rpi0V\Components;

trait HasAttributes
{
    // Propriété privée qui stocke les attributs sous forme de tableau associatif
    private array $attributes = [];

    /**
     * Méthode pour ajouter un attribut à l'objet.
     * 
     * @param string $attribute Le nom de l'attribut à ajouter
     * @param string $value La valeur de l'attribut
     * 
     * @return static Retourne l'objet actuel pour permettre un chaînage de méthodes
     */
    public function addAttribute(string $attribute, string $value): static
    {
        // Ajoute l'attribut au tableau des attributs
        $this->attributes[$attribute] = $value;

        // Retourne l'objet actuel pour un chaînage fluide de méthodes
        return $this;
    }

    /**
     * Méthode pour vérifier si un attribut existe dans l'objet.
     * 
     * @param string $attributeName Le nom de l'attribut à vérifier
     * 
     * @return bool Retourne vrai si l'attribut existe, sinon faux
     */
    public function hasAttribute(string $attributeName): bool
    {
        // Vérifie si l'attribut existe dans le tableau des attributs
        return array_key_exists($attributeName, $this->attributes);
    }

    /**
     * Méthode pour obtenir tous les attributs sous forme de tableau.
     * 
     * @return array Le tableau des attributs
     */
    protected function getAttributes(): array
    {
        return $this->attributes;
    }

    /**
     * Méthode pour vider tous les attributs de l'objet.
     * 
     * @return static Retourne l'objet actuel après avoir vidé les attributs
     */
    protected function clearAttributes(): static
    {
        // Vide le tableau des attributs
        $this->attributes = [];

        // Retourne l'objet actuel pour permettre un chaînage de méthodes
        return $this;
    }
}
