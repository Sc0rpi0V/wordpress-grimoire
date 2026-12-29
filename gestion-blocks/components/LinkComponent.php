<?php

namespace Sc0rpi0V\Components;

class LinkComponent extends TokenComponent
{
    /**
     * @var string $href L'URL de destination du lien.
     */
    protected string $href = '';

    /**
     * @var string $target La cible du lien (_blank, _self, etc.).
     */
    protected string $target = '';

    /**
     * @var string $rel Les relations du lien (nofollow, noreferrer, etc.).
     */
    protected string $rel = '';

    /**
     * Récupère l'attribut `href` du lien.
     *
     * @return string L'URL de destination.
     */
    public function getHref(): string
    {
        return $this->href;
    }

    /**
     * Définit l'attribut `href` du lien.
     *
     * @param string $href L'URL de destination.
     * @return self
     */
    public function setHref(string $href): self
    {
        $this->href = $href;
        return $this;
    }

    /**
     * Récupère l'attribut `target` du lien.
     *
     * @return string La cible du lien.
     */
    public function getTarget(): string
    {
        return $this->target;
    }

    /**
     * Définit l'attribut `target` du lien.
     *
     * @param string $target La cible du lien (_blank, _self, etc.).
     * @return self
     */
    public function setTarget(string $target): self
    {
        $this->target = $target;
        return $this;
    }

    /**
     * Récupère l'attribut `rel` du lien.
     *
     * @return string Les relations du lien.
     */
    public function getRel(): string
    {
        return $this->rel;
    }

    /**
     * Définit l'attribut `rel` du lien.
     *
     * @param string $rel Les relations du lien (nofollow, noreferrer, etc.).
     * @return self
     */
    public function setRel(string $rel): self
    {
        $this->rel = $rel;
        return $this;
    }

    /**
     * Génère le balisage HTML du lien.
     *
     * @return string Le HTML généré pour l'élément `<a>`.
     */
    public function getMarkup(): string
    {
        $this->setTagName('a'); // Définit le nom de la balise comme étant <a>

        // Ajoute l'attribut `href` si défini
        if (!empty($this->href)) {
            $this->addAttribute('href', $this->href);
        }

        // Ajoute l'attribut `target` si défini
        if (!empty($this->target)) {
            $this->addAttribute('target', $this->target);
        }

        // Ajoute l'attribut `rel` si défini
        if (!empty($this->rel)) {
            $this->addAttribute('rel', $this->rel);
        }

        // Appelle la méthode parent pour générer le HTML final
        return parent::getMarkup();
    }
}
