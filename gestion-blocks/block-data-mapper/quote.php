<?php

use Sc0rpi0V\Components\QuoteCompoundComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;
use Sc0rpi0V\Decorators\BlockGapDecorator;
use Sc0rpi0V\Decorators\TextFontSizeDecorator;
use Sc0rpi0V\Decorators\TextColorDecorator;

add_action('render_block_core/quote', 'domain_quote_render', 10, 3);

/**
 * Personnalisation du rendu du bloc quote.
 *
 * @param string    $blockContent Le contenu HTML brut du bloc.
 * @param array     $block        Les données du bloc, y compris les attributs.
 * @param WP_Block  $instance     L'instance du bloc.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_quote_render(
    string $blockContent,
    array $block,
    WP_Block $instance
): string {
    // Créer une instance du composant QuoteCompoundComponent pour gérer le rendu de la citation
    $quoteComponent = new QuoteCompoundComponent();
    $innerHtml = new InnerHtml();

    // Récupérer le contenu HTML brut de la citation
    $blockContent = $innerHtml->getInnerHtml($blockContent);
    // Extraire le contenu de la citation (élément <cite>)
    $citeContent = $innerHtml->getInnerHtmlFromTagName($blockContent, 'cite');

    // Trouver l'élément <cite> dans le contenu
    $citeContentElement = $innerHtml->getElement($blockContent, 'cite');

    // Si un élément <cite> est trouvé, le retirer du contenu principal de la citation
    if ($citeContentElement instanceof \DOMElement) {
        $citeContentHtml = $innerHtml->getHtmlFromElement($citeContentElement);
        $blockContent = str_replace($citeContentHtml, '', $blockContent);
    }

    // Si aucun élément <cite> n'est trouvé, retourner simplement le contenu de la citation sans modification
    if (empty($citeContentElement)) {
        return $blockContent;
    }

    // Ajouter des classes CSS pour la mise en page du composant de la citation
    $quoteComponent->addClass('flex flex-col');
    // Ajouter un décorateur pour espacer les éléments de la citation
    $quoteComponent->addDecorator(new BlockGapDecorator('xs'));

    // Appliquer des styles spécifiques à la citation
    $quoteComponent->getCiteComponent()->addClass('not-italic'); // Enlever l'italique de la citation
    $quoteComponent->getCiteComponent()->addClass('[&_strong]:!text-deep-800'); // Modifier le style du texte fort dans la citation

    // Appliquer des décorateurs pour la taille et la couleur du texte de la citation
    $quoteComponent
        ->getCiteComponent()
        ->addDecorator(new TextFontSizeDecorator('light-title')); // Modifier la taille du texte
    $quoteComponent
        ->getCiteComponent()
        ->addDecorator(new TextColorDecorator('deep-300')); // Modifier la couleur du texte

    // Appliquer un décorateur pour surcharger les styles par défaut de Gutenberg
    $quoteComponent->addDecorator(new OverrideGutenbergDecorator($block));

    // Ajouter le contenu principal de la citation et le contenu de la citation (l'auteur)
    $quoteComponent->getContentComponent()->addChild($blockContent);
    $quoteComponent->getCiteComponent()->addChild($citeContent);

    // Retourner le HTML final personnalisé pour le bloc de citation
    return $quoteComponent->getMarkup();
}
