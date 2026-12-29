<?php

// Déclaration de l'espace de noms pour organiser le code et éviter les conflits de noms
namespace Sc0rpi0V\Components;

// Définition de la classe AudioComponent qui étend la classe TokenComponent
class AudioComponent extends TokenComponent
{
    // Déclaration des propriétés privées de la classe
    // Ces propriétés gèrent l'attribut "src" (source du fichier audio), l'option "autoplay" (lecture automatique), et l'option "loop" (répétition en boucle)
    private string $src = '';    // Source du fichier audio (URL)
    private bool $autoplay = false;  // Indique si l'audio doit démarrer automatiquement (false par défaut)
    private bool $loop = false;      // Indique si l'audio doit se répéter en boucle (false par défaut)

    // Méthode publique pour obtenir la source du fichier audio
    public function getSrc(): string
    {
        return $this->src;
    }

    // Méthode publique pour définir la source du fichier audio
    // Retourne l'objet courant pour permettre un chaînage de méthodes (pattern fluent)
    public function setSrc(string $src): self
    {
        $this->src = $src;
        return $this;  // Permet le chaînage (ex : $audioComponent->setSrc()->setAutoplay())
    }

    // Méthode publique pour savoir si l'autoplay est activé
    public function isAutoplay(): bool
    {
        return $this->autoplay;
    }

    // Méthode publique pour activer ou désactiver l'autoplay
    // Retourne l'objet courant pour permettre un chaînage de méthodes
    public function setAutoplay(bool $autoplay): self
    {
        $this->autoplay = $autoplay;
        return $this;
    }

    // Méthode publique pour savoir si le loop est activé
    public function isLoop(): bool
    {
        return $this->loop;
    }

    // Méthode publique pour activer ou désactiver la boucle
    // Retourne l'objet courant pour permettre un chaînage de méthodes
    public function setLoop(bool $loop): self
    {
        $this->loop = $loop;
        return $this;
    }

    // Méthode publique pour générer le code HTML (markup) final pour l'élément audio
    public function getMarkup(): string
    {
        // Définit la balise HTML du composant comme étant 'audio'
        $this->setTagName('audio');

        // Si la source du fichier audio est vide, on retourne une chaîne vide (pas de balise audio générée)
        if (empty($this->getSrc())) {
            return '';
        }

        // Ajoute l'attribut 'src' avec la valeur de la source audio (l'URL du fichier audio)
        $this->addAttribute('src', $this->getSrc());
        
        // Ajoute l'attribut 'controls' pour permettre aux utilisateurs de contrôler la lecture (pause, volume, etc.)
        $this->addAttribute('controls', '');

        // Si l'autoplay est activé, ajoute l'attribut 'autoplay' à la balise audio
        if ($this->isAutoplay()) {
            $this->addAttribute('autoplay', '');
        }

        // Si la boucle est activée, ajoute l'attribut 'loop' à la balise audio
        if ($this->isLoop()) {
            $this->addAttribute('loop', '');
        }

        // Appelle la méthode getMarkup() de la classe parente (TokenComponent) pour générer et retourner le code HTML final
        return parent::getMarkup();
    }
}
