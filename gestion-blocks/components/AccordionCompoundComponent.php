<?php

// Déclaration de l'espace de noms pour organiser le code et éviter les conflits de noms
namespace Sc0rpi0V\Components;

// Définition de la classe AccordionCompoundComponent qui étend la classe TokenComponent
class AccordionCompoundComponent extends TokenComponent
{
    // Déclaration des propriétés privées de la classe
    // Ces propriétés sont utilisées pour contenir les composants du résumé (summary) et du contenu (content) de l'accordéon
    private SummaryComponent $summaryComponent;
    private TokenComponent $contentComponent;

    // Propriété privée qui détermine si le contenu doit être affiché ou non (initialisé à false)
    private bool $showContent = false;

    // Constructeur de la classe
    public function __construct()
    {
        // Initialisation du composant résumé en créant une instance de SummaryComponent
        $this->summaryComponent = new SummaryComponent();
        
        // Initialisation du composant de contenu en créant une instance de TokenComponent
        $this->contentComponent = new TokenComponent();
    }

    // Méthode publique pour définir la visibilité du contenu
    // Prend un booléen en paramètre pour définir si le contenu sera affiché ou non
    public function setShowContent(bool $showContent): void
    {
        $this->showContent = $showContent;
    }

    // Méthode publique pour récupérer l'état de la visibilité du contenu (true ou false)
    public function getShowContent(): bool
    {
        return $this->showContent;
    }

    // Méthode publique pour obtenir le composant résumé
    public function getSummaryComponent(): SummaryComponent
    {
        return $this->summaryComponent;
    }

    // Méthode publique pour obtenir le composant de contenu
    public function getContentComponent(): TokenComponent
    {
        return $this->contentComponent;
    }

    // Méthode publique pour obtenir le code HTML (markup) final généré par l'accordéon
    public function getMarkup(): string
    {
        // Définit le nom de la balise HTML du composant comme étant 'details'
        $this->setTagName('details');
        
        // Ajoute une classe CSS pour styliser le composant comme un bloc de détails
        $this->addClass('wp-block-details');

        // Si le contenu doit être affiché (selon la valeur de $showContent), on ajoute l'attribut 'open' pour que l'accordéon soit ouvert par défaut
        if ($this->getShowContent()) {
            $this->addAttribute('open', true);
        }

        // Ajoute une classe CSS au composant de contenu pour le styliser
        $this->contentComponent->addClass('wp-block-details__wrapper');

        // Ajoute le code HTML du composant résumé et du composant de contenu en tant qu'enfants de l'élément 'details'
        $this->addChild($this->summaryComponent->getMarkup());
        $this->addChild($this->contentComponent->getMarkup());

        // Appelle la méthode getMarkup() de la classe parente (TokenComponent) pour récupérer et retourner le code HTML final
        return parent::getMarkup();
    }
}
