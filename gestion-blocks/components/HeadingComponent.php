<?php

namespace Sc0rpi0V\Components;

class HeadingComponent extends TokenComponent
{
    // Propriété privée pour stocker le niveau de l'en-tête, par défaut 2 (h2)
    private int $level = 2;

    /**
     * Méthode pour récupérer le niveau de l'en-tête (h1, h2, etc.).
     *
     * Cette méthode retourne le niveau actuel de l'en-tête, qui est un entier compris entre 1 et 6.
     *
     * @return int Le niveau de l'en-tête.
     */
    public function getLevel(): int
    {
        return $this->level;
    }

    /**
     * Méthode pour définir le niveau de l'en-tête.
     *
     * Cette méthode permet de définir le niveau de l'en-tête (h1, h2, etc.), où 1 représente le niveau le plus élevé.
     * Elle vérifie que le niveau soit dans la plage valide (1 à 6) avant de l'assigner.
     *
     * @param int $level Le niveau de l'en-tête à définir (compris entre 1 et 6).
     * @return static L'instance actuelle de l'objet, pour permettre la chaîne de méthodes.
     */
    public function setLevel(int $level): static
    {
        // Vérifie que le niveau soit compris entre 1 et 6
        if ($level < 1) {
            $level = 1;  // Si le niveau est inférieur à 1, le fixer à 1 (h1)
        } elseif ($level > 6) {
            $level = 6;  // Si le niveau est supérieur à 6, le fixer à 6 (h6)
        }

        // Définit le niveau de l'en-tête
        $this->level = $level;

        // Retourne l'instance actuelle pour permettre un enchaînement des appels de méthode
        return $this;
    }

    /**
     * Méthode pour générer le code HTML de l'en-tête.
     *
     * Cette méthode génère le code HTML en fonction du niveau d'en-tête défini.
     * Elle ajoute également la classe CSS 'wp-block-heading' pour la stylisation.
     *
     * @return string Le code HTML généré pour l'en-tête.
     */
    public function getMarkup(): string
    {
        // Définit la balise de l'en-tête en fonction du niveau (h1, h2, etc.)
        $this->setTagName('h' . $this->getLevel());

        // Ajoute la classe CSS pour la stylisation
        $this->addClass('wp-block-heading');

        // Retourne le code HTML de l'en-tête en utilisant la méthode parente
        return parent::getMarkup();
    }
}
