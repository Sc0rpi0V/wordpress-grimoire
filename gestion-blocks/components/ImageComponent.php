<?php

namespace Sc0rpi0V\Components;

class ImageComponent extends TokenComponent
{
    // Propriétés protégées pour stocker les attributs de l'image
    protected string $title = '';  // Titre de l'image
    protected string $alt = '';    // Texte alternatif de l'image
    protected string $src = '';    // Source (URL) de l'image

    /**
     * Méthode pour obtenir le titre de l'image.
     * 
     * @return string Le titre de l'image.
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Méthode pour définir le titre de l'image.
     * 
     * @param string $title Le titre de l'image.
     * @return self L'instance actuelle de l'objet pour permettre le chaînage de méthodes.
     */
    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    /**
     * Méthode pour obtenir le texte alternatif de l'image.
     * 
     * @return string Le texte alternatif de l'image.
     */
    public function getAlt(): string
    {
        return $this->alt;
    }

    /**
     * Méthode pour définir le texte alternatif de l'image.
     * 
     * @param string $alt Le texte alternatif de l'image.
     * @return self L'instance actuelle de l'objet pour permettre le chaînage de méthodes.
     */
    public function setAlt(string $alt): self
    {
        $this->alt = $alt;
        return $this;
    }

    /**
     * Méthode pour obtenir l'URL de la source de l'image.
     * 
     * @return string L'URL de la source de l'image.
     */
    public function getSrc(): string
    {
        return $this->src;
    }

    /**
     * Méthode pour définir l'URL de la source de l'image.
     * 
     * @param string $src L'URL de la source de l'image.
     * @return self L'instance actuelle de l'objet pour permettre le chaînage de méthodes.
     */
    public function setSrc(string $src): self
    {
        $this->src = $src;
        return $this;
    }

    /**
     * Méthode pour générer le code HTML de l'image avec les attributs appropriés.
     * 
     * Si l'attribut `src` est défini, il sera ajouté comme attribut de l'élément `<img>`.
     * Si les attributs `alt` et `title` sont définis, ils seront également ajoutés à l'élément `<img>`.
     * 
     * @return string Le code HTML de l'image avec les attributs définis.
     */
    public function getMarkup(): string
    {
        // Si la source de l'image (src) est définie, ajouter l'attribut 'src'
        if (!empty($this->getSrc())) {
            $this->addAttribute('src', $this->src);
        }

        // Si le texte alternatif (alt) est défini, ajouter l'attribut 'alt'
        if (!empty($this->alt)) {
            $this->addAttribute('alt', $this->alt);
        }

        // Si le titre (title) est défini, ajouter l'attribut 'title'
        if (!empty($this->title)) {
            $this->addAttribute('title', $this->title);
        }

        // Préparer et récupérer les attributs sous forme de chaîne
        $attributes = $this->prepareAttributes();

        // Retourner le code HTML de l'image avec les attributs
        return '<img ' . $attributes . '>';
    }
}
