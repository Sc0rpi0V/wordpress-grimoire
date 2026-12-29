<?php

// Déclaration de l'espace de noms pour organiser le code et éviter les conflits de noms
namespace Sc0rpi0V\Components;

// Définition de la classe AudioCompoundComponent qui étend la classe TokenComponent
class AudioCompoundComponent extends TokenComponent
{
    // Déclaration des propriétés privées de la classe
    // Ces propriétés représentent les composants Audio et FigCaption
    private AudioComponent $audio;      // Le composant audio qui contient la balise <audio>
    private FigCaptionComponent $figCaption;  // Le composant de légende qui contient la balise <figcaption>

    // Constructeur de la classe
    public function __construct()
    {
        // Initialisation des composants audio et figCaption en créant des instances des classes correspondantes
        $this->audio = new AudioComponent();
        $this->figCaption = new FigCaptionComponent();

        // Définit le nom de la balise HTML de ce composant comme étant 'figure' (un élément HTML qui peut contenir des médias)
        $this->setTagName('figure');
    }

    // Méthode publique pour obtenir le composant Audio
    public function getAudioComponent(): AudioComponent
    {
        return $this->audio;
    }

    // Méthode publique pour définir le composant Audio
    // Permet de remplacer le composant audio actuel par un autre
    // Retourne l'objet courant pour permettre un chaînage de méthodes
    public function setAudioComponent(AudioComponent $audio): self
    {
        $this->audio = $audio;
        return $this;  // Permet le chaînage (ex : $audioComponent->setAudioComponent()->setFigCaptionComponent())
    }

    // Méthode publique pour obtenir le composant FigCaption
    public function getFigCaptionComponent(): FigCaptionComponent
    {
        return $this->figCaption;
    }

    // Méthode publique pour définir le composant FigCaption
    // Permet de remplacer le composant de légende actuel par un autre
    // Retourne l'objet courant pour permettre un chaînage de méthodes
    public function setFigCaptionComponent(FigCaptionComponent $figCaption): self
    {
        $this->figCaption = $figCaption;
        return $this;  // Permet le chaînage
    }

    // Méthode publique pour générer le code HTML (markup) final pour l'élément figure
    public function getMarkup(): string
    {
        // Vérifie si la source du composant audio est vide (si le fichier audio n'est pas défini)
        // Si c'est le cas, retourne une chaîne vide (pas de balise <figure> générée)
        if (empty($this->getAudioComponent()->getSrc())) {
            return '';
        }

        // Ajoute le composant audio à la liste des enfants du composant figure (dans la balise <figure>)
        $this->addChild($this->getAudioComponent()->getMarkup());

        // Si le composant FigCaption contient des enfants (par exemple une légende), l'ajoute aussi comme enfant
        if (!empty($this->getFigCaptionComponent()->getChildren())) {
            $this->addChild($this->getFigCaptionComponent()->getMarkup());
        }

        // Appelle la méthode getMarkup() de la classe parente (TokenComponent) pour générer et retourner le code HTML final
        return parent::getMarkup();
    }
}
