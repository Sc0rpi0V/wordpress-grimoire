<?php

namespace Sc0rpi0V\Components;

class QuoteCompoundComponent extends TokenComponent
{
    /**
     * @var TokenComponent $citeComponent Composant représentant la citation (auteur, source).
     */
    private TokenComponent $citeComponent;

    /**
     * @var TokenComponent $contentComponent Composant représentant le contenu du texte de la citation.
     */
    private TokenComponent $contentComponent;

    /**
     * Constructeur initialisant les composants nécessaires.
     */
    public function __construct()
    {
        $this->citeComponent = new TokenComponent();
        $this->contentComponent = new TokenComponent();
    }

    /**
     * Retourne le composant pour le contenu principal de la citation.
     *
     * @return TokenComponent
     */
    public function getContentComponent(): TokenComponent
    {
        return $this->contentComponent;
    }

    /**
     * Retourne le composant pour la citation ou la source de l'auteur.
     *
     * @return TokenComponent
     */
    public function getCiteComponent(): TokenComponent
    {
        return $this->citeComponent;
    }

    /**
     * Génère le balisage HTML du composant de citation.
     *
     * @return string Le HTML généré pour le composant.
     */
    public function getMarkup(): string
    {
        // Définition de la balise principale et des classes
        $this->setTagName('blockquote');
        $this->addClass('wp-block-quote');

        // Configuration du composant pour le contenu principal
        $this->contentComponent->addClass('wp-block-quote__content');

        // Configuration du composant pour l'auteur ou la source
        $this->citeComponent->setTagName('cite');

        // Ajout des sous-composants dans le composant principal
        $this->addChild($this->contentComponent->getMarkup());
        $this->addChild($this->citeComponent->getMarkup());

        // Génération du HTML final via la méthode parente
        return parent::getMarkup();
    }
}
