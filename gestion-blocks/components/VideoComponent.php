<?php

namespace Sc0rpi0V\Components;

class VideoComponent extends TokenComponent
{
    /**
     * @var string $src L'URL source de la vidéo.
     */
    protected string $src = '';

    /**
     * @var bool $playsInline Indique si la vidéo doit être lue en ligne sans mode plein écran.
     */
    protected bool $playsInline = false;

    /**
     * @var bool $muted Indique si la vidéo est en mode muet.
     */
    protected bool $muted = false;

    /**
     * @var bool $loop Indique si la vidéo doit boucler après sa fin.
     */
    protected bool $loop = false;

    /**
     * @var bool $autoplay Indique si la vidéo doit se lire automatiquement.
     */
    protected bool $autoplay = false;

    /**
     * @var bool $controls Indique si les contrôles de la vidéo doivent être affichés.
     */
    protected bool $controls = false;

    /**
     * Constructeur de la classe `VideoComponent`.
     */
    public function __construct()
    {
        $this->setTagName('video');
    }

    /**
     * Obtient la source de la vidéo.
     *
     * @return string
     */
    public function getSrc(): string
    {
        return $this->src;
    }

    /**
     * Définit la source de la vidéo.
     *
     * @param string $src
     * @return self
     */
    public function setSrc(string $src): self
    {
        $this->src = $src;
        return $this;
    }

    /**
     * Vérifie si la vidéo est lue en ligne.
     *
     * @return bool
     */
    public function isPlaysInline(): bool
    {
        return $this->playsInline;
    }

    /**
     * Définit si la vidéo doit être lue en ligne.
     *
     * @param bool $playsInline
     * @return self
     */
    public function setPlaysInline(bool $playsInline): self
    {
        $this->playsInline = $playsInline;
        return $this;
    }

    /**
     * Vérifie si la vidéo est muette.
     *
     * @return bool
     */
    public function isMuted(): bool
    {
        return $this->muted;
    }

    /**
     * Définit si la vidéo est muette.
     *
     * @param bool $muted
     * @return self
     */
    public function setMuted(bool $muted): self
    {
        $this->muted = $muted;
        return $this;
    }

    /**
     * Vérifie si la vidéo est en boucle.
     *
     * @return bool
     */
    public function isLoop(): bool
    {
        return $this->loop;
    }

    /**
     * Définit si la vidéo doit boucler.
     *
     * @param bool $loop
     * @return self
     */
    public function setLoop(bool $loop): self
    {
        $this->loop = $loop;
        return $this;
    }

    /**
     * Vérifie si la vidéo se lit automatiquement.
     *
     * @return bool
     */
    public function isAutoplay(): bool
    {
        return $this->autoplay;
    }

    /**
     * Définit si la vidéo doit se lire automatiquement.
     *
     * @param bool $autoplay
     * @return self
     */
    public function setAutoplay(bool $autoplay): self
    {
        $this->autoplay = $autoplay;
        return $this;
    }

    /**
     * Vérifie si la vidéo a des contrôles.
     *
     * @return bool
     */
    public function hasControls(): bool
    {
        return $this->controls;
    }

    /**
     * Définit si les contrôles de la vidéo doivent être affichés.
     *
     * @param bool $controls
     * @return self
     */
    public function setControls(bool $controls): self
    {
        $this->controls = $controls;
        return $this;
    }

    /**
     * Génère le balisage HTML du composant vidéo.
     *
     * @return string
     */
    public function getMarkup(): string
    {
        if (empty($this->getSrc())) {
            return ''; // Si la source n'est pas définie, on retourne une chaîne vide.
        }

        // Ajout de la source en tant qu'attribut.
        $this->addAttribute('src', $this->getSrc());

        // Ajout des attributs conditionnels.
        if ($this->isPlaysInline()) {
            $this->addAttribute('playsInline', '');
        }

        if ($this->isMuted()) {
            $this->addAttribute('muted', '');
        }

        if ($this->isLoop()) {
            $this->addAttribute('loop', '');
        }

        if ($this->isAutoplay()) {
            $this->addAttribute('autoplay', '');
        }

        if ($this->hasControls()) {
            $this->addAttribute('controls', '');
        }

        $this->prepareAttributes();

        return parent::getMarkup();
    }
}
