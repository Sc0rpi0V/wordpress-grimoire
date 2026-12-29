<?php

// Inclusion des classes nécessaires pour personnaliser le bloc navigation-submenu
use Sc0rpi0V\Components\NavigationSubmenuCompoundComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\ButtonBehaviourDecorator;
use Sc0rpi0V\Components\IconComponent;
use Sc0rpi0V\Decorators\NavigationLinkDecorator;

// Hook pour personnaliser le rendu du bloc navigation-submenu
add_action('render_block_core/navigation-submenu', 'navigationSubmenu', 10, 3);

/**
 * Personnalisation du bloc navigation-submenu.
 *
 * @param string   $blockContent Contenu HTML initial généré pour le bloc.
 * @param array    $block        Données du bloc, y compris ses attributs.
 * @param WP_Block $instance     Instance complète du bloc.
 * @return string                Contenu HTML personnalisé.
 */
function navigationSubmenu(
    string $blockContent,
    array $block,
    WP_Block $instance
): string {
    // Initialisation du composant NavigationSubmenu
    $navigationSubmenuComponent = new NavigationSubmenuCompoundComponent();
    $innerHtml = new InnerHtml();

    // Extraction des éléments HTML nécessaires (lien <a> et sous-menu <ul>)
    $navigationLinkElement = $innerHtml->getElement($blockContent, 'a');
    $submenuElement = $innerHtml->getElement($blockContent, 'ul');
    $icon = new IconComponent('arrow_bottom'); // Icône pour indiquer un sous-menu

    // Vérification de la validité des éléments <a> et <ul>
    if (
        empty($navigationLinkElement) ||
        !$navigationLinkElement instanceof DOMElement ||
        !$submenuElement instanceof DOMElement
    ) {
        return ''; // Retourne un contenu vide si les éléments requis ne sont pas trouvés
    }

    // Ajout d'un attribut pour la gestion du comportement avec Alpine.js
    $navigationSubmenuComponent->addAttribute('x-data', '{isSubmenuOpen: false}');

    // Configuration du bouton principal (texte et icône)
    $navigationSubmenuComponent->getButton()->addChild($navigationLinkElement->textContent);
    $navigationSubmenuComponent->getButton()->addDecorator(new ButtonBehaviourDecorator());
    $navigationSubmenuComponent->getButton()->addDecorator(new NavigationLinkDecorator());
    $navigationSubmenuComponent->getButton()->addChild($icon->getMarkup());

    // Ajout des classes CSS au bouton
    $navigationSubmenuComponent
        ->getButton()
        ->addClass('[&_svg]:pointer-events-none flex w-full sm:w-auto');

    // Configuration du sous-menu <ul>
    $navigationSubmenuComponent
        ->getSubmenu()
        ->addClass('md:absolute md:top-full md:translate-y-4 w-full');
    $navigationSubmenuComponent
        ->getSubmenu()
        ->addClass('md:bg-primary-950 md:shadow-md');
    $navigationSubmenuComponent
        ->getSubmenu()
        ->addClass('hidden aria-expanded:block');

    // Ajout des blocs enfants au sous-menu
    foreach ($instance->inner_blocks as $innerBlock) {
        $navigationSubmenuComponent->getSubmenu()->addChild($innerBlock->render());
    }

    // Retourne le rendu final du composant personnalisé
    return $navigationSubmenuComponent->getMarkup();
}
