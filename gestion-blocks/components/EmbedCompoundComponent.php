<?php

namespace Sc0rpi0V\Components;

// Définition de la classe EmbedCompoundComponent qui étend la classe TokenComponent
// Cette classe représente un composant qui génère un bloc d'embed (intégration) avec une légende.
class EmbedCompoundComponent extends TokenComponent
{
    // Déclaration de la propriété privée qui contient le composant de légende
    private TokenComponent $figCaptionComponent;

    // Constructeur de la classe, initialise le composant de légende
    public function __construct()
    {
        // Création du composant figcaption (légende de l'élément embed)
        $this->figCaptionComponent = new TokenComponent();
    }

    // Méthode pour récupérer le composant de légende
    public function getFigCaptionComponent(): TokenComponent
    {
        return $this->figCaptionComponent;
    }

    // Génère le code HTML (markup) pour l'élément d'intégration (embed)
    public function getMarkup(): string
    {
        // Définition de l'élément principal comme 'figure', un élément sémantique utilisé pour les intégrations avec légende
        $this->setTagName('figure');
        
        // Ajout de la classe CSS pour l'élément d'embed
        $this->addClass('wp-block-embed');

        // Définition du tag pour le composant de légende comme 'figcaption'
        $this->figCaptionComponent->setTagName('figcaption');

        // Ajout du composant de légende comme enfant de l'élément principal
        $this->addChild($this->figCaptionComponent->getMarkup());

        // Retourne le code HTML final en appelant la méthode getMarkup() de la classe parente
        return parent::getMarkup();
    }
}
