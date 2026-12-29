<?php

// Inclusion des classes nécessaires pour personnaliser le bloc navigation-link
use Sc0rpi0V\Components\NavigationLinkCompoundComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\ButtonBehaviourDecorator;
use Sc0rpi0V\Decorators\NavigationLinkDecorator;

// Hook pour personnaliser le rendu du bloc navigation-link
add_action('render_block_core/navigation-link', 'navigationLink', 10, 3);

/**
 * Personnalisation du bloc navigation-link.
 *
 * @param string   $blockContent Contenu HTML initial généré pour le bloc.
 * @param array    $block        Données du bloc, y compris ses attributs.
 * @param WP_Block $instance     Instance complète du bloc.
 * @return string                Contenu HTML personnalisé.
 */
function navigationLink(
    string $blockContent,
    array $block,
    WP_Block $instance
): string {
    // Initialisation du composant NavigationLink
    $navigationLinkComponent = new NavigationLinkCompoundComponent();

    // Extraction de l'élément <a> à partir du contenu HTML
    $innerHtml = new InnerHtml();
    $navigationLinkElement = $innerHtml->getElement($blockContent, 'a');

    // Si aucun élément <a> n'est trouvé, retourne un contenu vide
    if (empty($navigationLinkElement)) {
        return '';
    }

    // Si l'élément est bien un DOMElement, configure ses attributs et styles
    if ($navigationLinkElement instanceof DOMElement) {
        // Récupération des attributs href, target, et rel
        $href = $navigationLinkElement->getAttribute('href');
        $target = $navigationLinkElement->getAttribute('target');
        $rel = $navigationLinkElement->getAttribute('rel');

        // Ajout de l'attribut href au composant
        if (!empty($href)) {
            $navigationLinkComponent->getLink()->setHref($href);
        }

        // Ajout de l'attribut target au composant
        if (!empty($target)) {
            $navigationLinkComponent->getLink()->setTarget($target);
        }

        // Ajout de l'attribut rel au composant
        if (!empty($rel)) {
            $navigationLinkComponent->getLink()->setRel($rel);
        }

        // Ajout des décorateurs pour le style et le comportement du lien
        $navigationLinkComponent->getLink()->addDecorator(new ButtonBehaviourDecorator());
        $navigationLinkComponent->getLink()->addDecorator(new NavigationLinkDecorator());

        // Ajout des classes CSS personnalisées
        $navigationLinkComponent->getLink()->addClass('md:!p-3 xl:!px-6');
        $navigationLinkComponent->getLink()->addClass('w-full sm:w-auto');

        // Ajout du contenu texte de l'élément <a> en tant qu'enfant
        $navigationLinkComponent->getLink()->addChild($navigationLinkElement->textContent);
    }

    // Retourne le rendu final du composant personnalisé
    return $navigationLinkComponent->getMarkup();
}
