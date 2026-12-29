<?php

namespace Sc0rpi0V\Components;

class NavigationSubmenuCompoundComponent extends TokenComponent
{
    /**
     * @var ListComponent $submenu Composant pour gérer le sous-menu.
     */
    private ListComponent $submenu;

    /**
     * @var ButtonComponent $button Composant pour le bouton de bascule du sous-menu.
     */
    private ButtonComponent $button;

    /**
     * Constructeur initialisant les composants nécessaires.
     */
    public function __construct()
    {
        $this->submenu = new ListComponent();
        $this->button = new ButtonComponent();
    }

    /**
     * Retourne le composant sous-menu.
     *
     * @return ListComponent
     */
    public function getSubmenu(): ListComponent
    {
        return $this->submenu;
    }

    /**
     * Retourne le composant bouton.
     *
     * @return ButtonComponent
     */
    public function getButton(): ButtonComponent
    {
        return $this->button;
    }

    /**
     * Génère le balisage HTML du composant sous-menu de navigation.
     *
     * @return string Le HTML généré pour le composant.
     */
    public function getMarkup(): string
    {
        // Configuration de la classe principale et des attributs du conteneur
        $this->addClass('wp-block-navigation-item')
            ->addClass('relative')
            ->addAttribute('@click.outside', 'isSubmenuOpen = false');

        // Configuration du bouton
        $this->getButton()
            ->addClass('wp-block-navigation-submenu__toggle')
            ->addAttribute('@click', 'isSubmenuOpen = !isSubmenuOpen') // Gestion de l'état d'ouverture/fermeture
            ->addAttribute(':aria-expanded', 'isSubmenuOpen') // Accessibilité : état d'expansion
            ->addAttribute('x-ref', 'button') // Référence pour Alpine.js
            ->addAttribute('type', 'button'); // Type du bouton

        // Configuration du sous-menu
        $this->getSubmenu()
            ->setTagName('ul') // Définit la balise HTML en tant que liste non ordonnée
            ->addClass('wp-block-navigation-submenu') // Classe principale pour le sous-menu
            ->addAttribute(':aria-expanded', 'isSubmenuOpen') // Accessibilité : état d'expansion
            ->addAttribute('x-cloak', ''); // Cache le sous-menu tant qu'il n'est pas chargé

        // Ajout de classes utilitaires pour le style des liens dans le sous-menu
        $this->getSubmenu()->addClass('[&_a]:w-full');

        // Ajout des composants au conteneur principal
        $this->addChild($this->getButton()->getMarkup());
        $this->addChild($this->getSubmenu()->getMarkup());

        // Génère le HTML final via la méthode parente
        return parent::getMarkup();
    }
}
