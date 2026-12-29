<?php

use Sc0rpi0V\Components\SocialLinkComponent;
use Sc0rpi0V\Components\InnerHtml;

add_action('render_block_core/social-link', 'domain_social_link_render', 10, 3);

/**
 * Personnalisation du rendu du bloc social-link.
 *
 * @param string    $blockContent Le contenu HTML brut du bloc.
 * @param array     $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_social_link_render(
    string $blockContent,
    array $block,
    WP_Block $instance
): string {
    // Créer une instance du composant SocialLinkComponent pour gérer l'affichage du lien social
    $socialComponent = new SocialLinkComponent();
    $innerHtml = new InnerHtml();

    // Obtenir le contenu HTML du bloc
    $htmlContent = $innerHtml->getInnerHtml($blockContent);
    // Ajouter ce contenu comme enfant du composant SocialLink
    $socialComponent->addChild($htmlContent);

    // Si l'attribut 'url' est défini, définir l'URL du lien
    if (!empty($block['attrs']['url'])) {
        $socialComponent->setHref($block['attrs']['url']);
    }

    // Si l'attribut 'service' est défini, définir le service (par exemple, Facebook, Twitter, etc.)
    if (!empty($block['attrs']['service'])) {
        $socialComponent->setService($block['attrs']['service']);
    }

    // Ajouter des classes CSS personnalisées pour personnaliser le style du lien social
    $socialComponent->addClass(
        '[&_a]:flex-none [&_a]:inline-flex [&_a]:items-center [&_a]:justify-center'
    );
    $socialComponent->addClass(
        '[&_a]:rounded-full [&_a]:!bg-foreground [&_a]:w-8 [&_a]:h-8'
    );
    $socialComponent->addClass(
        '[&_svg]:fill-background [&_svg]:pointer-events-none'
    );

    // Retourner le HTML final généré pour le lien social
    return $socialComponent->getMarkup();
}
