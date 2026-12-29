<?php

use Sc0rpi0V\Components\SocialLinksComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\HorizontalAlignDecorator;

add_action('render_block_core/social-links', 'domain_social_links_render', 10, 3);

/**
 * Personnalisation du rendu du bloc social-links.
 *
 * @param string    $blockContent Le contenu HTML brut du bloc.
 * @param array     $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_social_links_render(
    string $blockContent,
    array $block,
    WP_Block $instance
): string {
    // Créer une instance du composant SocialLinksComponent pour gérer l'affichage des liens sociaux
    $socialComponent = new SocialLinksComponent();
    $innerHtml = new InnerHtml();

    // Obtenir le contenu HTML du bloc
    $htmlContent = $innerHtml->getInnerHtml($blockContent);
    // Ajouter ce contenu comme enfant du composant SocialLinks
    $socialComponent->addChild($htmlContent);

    // Si l'attribut 'align' est défini, ajouter un décorateur pour l'alignement
    if (!empty($block['attrs']['align'])) {
        $socialComponent->addDecorator(
            new HorizontalAlignDecorator($block['attrs']['align'])
        );
    }

    // Ajouter des classes CSS personnalisées pour ajouter un espacement et définir l'affichage en flex
    $socialComponent->addClass('gap-2 flex');

    // Retourner le HTML final généré pour les liens sociaux
    return $socialComponent->getMarkup();
}
