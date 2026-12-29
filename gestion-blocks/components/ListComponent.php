<?php

namespace Sc0rpi0V\Components;

class ListComponent extends TokenComponent
{
    /**
     * @var bool $ordered Détermine si la liste est ordonnée (<ol>) ou non (<ul>).
     */
    private bool $ordered = false;

    /**
     * @var string $type Définit le style des puces (disc, circle, square, etc.).
     */
    private string $type = 'disc';

    /**
     * @var int $start Détermine la valeur de départ pour les listes ordonnées (<ol>).
     */
    private int $start = 1;

    /**
     * Définit si la liste est ordonnée (<ol>).
     *
     * @param bool $ordered Vrai pour une liste ordonnée, faux sinon.
     * @return void
     */
    public function ordered(bool $ordered = true): void
    {
        $this->ordered = $ordered;
    }

    /**
     * Vérifie si la liste est ordonnée (<ol>).
     *
     * @return bool Vrai si la liste est ordonnée, faux sinon.
     */
    public function isOrdered(): bool
    {
        return $this->ordered;
    }

    /**
     * Définit le type de style pour la liste.
     *
     * @param string $type Le style des puces (disc, circle, square, etc.).
     * @return void
     */
    public function setType(string $type): void
    {
        $this->type = $type;
    }

    /**
     * Récupère le type de style pour la liste.
     *
     * @return string Le style des puces.
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Définit la valeur de départ pour une liste ordonnée.
     *
     * @param int $start La valeur de départ.
     * @return void
     */
    public function setStart(int $start): void
    {
        $this->start = $start;
    }

    /**
     * Récupère la valeur de départ pour une liste ordonnée.
     *
     * @return int La valeur de départ.
     */
    public function getStart(): int
    {
        return $this->start;
    }

    /**
     * Génère le balisage HTML de la liste.
     *
     * @return string Le HTML généré pour la liste.
     */
    public function getMarkup(): string
    {
        // Définit le tag par défaut comme étant <ul>
        $this->setTagName('ul');

        // Si la liste est ordonnée, change le tag en <ol>
        if ($this->isOrdered()) {
            $this->setTagName('ol');

            // Ajoute l'attribut 'start' si la valeur de départ est supérieure à 1
            if ($this->start > 1) {
                $this->addAttribute('start', (string)$this->start);
            }
        } else {
            // Si c'est une liste non ordonnée, applique le type des puces
            if (!empty($this->type)) {
                $this->addAttribute('type', $this->type);
            }
        }

        // Appelle la méthode parent pour générer le HTML complet
        return parent::getMarkup();
    }
}
