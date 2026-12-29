<?php

// Inclusion des classes nécessaires pour personnaliser le bloc media-text
use Sc0rpi0V\Components\MediaTextCompoundComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\TextTransformDecorator;
use Sc0rpi0V\Decorators\TextDecorationDecorator;
use Sc0rpi0V\Decorators\PaddingTopDecorator;
use Sc0rpi0V\Decorators\PaddingBottomDecorator;
use Sc0rpi0V\Decorators\PaddingLeftDecorator;
use Sc0rpi0V\Decorators\PaddingRightDecorator;
use Sc0rpi0V\Decorators\MarginTopDecorator;
use Sc0rpi0V\Decorators\MarginBottomDecorator;
use Sc0rpi0V\Decorators\MarginLeftDecorator;
use Sc0rpi0V\Decorators\MarginRightDecorator;
use Sc0rpi0V\Decorators\AlignDecorator;
use Sc0rpi0V\Decorators\BackgroundColorDecorator;
use Sc0rpi0V\Decorators\TextColorDecorator;
use Sc0rpi0V\Decorators\LinkColorDecorator;
use Sc0rpi0V\Decorators\LinkColorHoverDecorator;
use Sc0rpi0V\Decorators\TextFontSizeDecorator;
use Sc0rpi0V\Decorators\IsStyleGradientDecorator;
use Sc0rpi0V\Decorators\MediaSpacingDecorator;

// Hook pour modifier le rendu du bloc media-text
add_action('render_block_core/media-text', 'domain_media_text_render', 10, 3);

/**
 * Fonction pour personnaliser le rendu du bloc media-text.
 *
 * @param string   $blockContent Contenu HTML par défaut généré pour le bloc.
 * @param array    $block        Données du bloc, y compris ses attributs.
 * @param WP_Block $instance     Instance complète du bloc.
 * @return string                Contenu HTML personnalisé.
 */
function domain_media_text_render(
    string $blockContent,
    array $block,
    WP_Block $instance
): string {
    // Initialisation du composant MediaText
    $mediaText = new MediaTextCompoundComponent();
    $innerHtml = new InnerHtml();

    // Récupération du contenu interne et de l'image
    $htmlContent = $innerHtml->getInnerHtml($blockContent);
    $mediaContent = $innerHtml->getElement($blockContent, 'img');

    // Gestion de l'attribut "alt" pour l'image
    $alt = $mediaContent->getAttribute('alt') ?? '';
    if (!empty($alt)) {
        $mediaText->getImageComponent()->setAlt($alt);
    }

    // Si aucune image n'est trouvée, retourne le contenu original
    if (empty($mediaContent) || !($mediaContent instanceof \DOMElement)) {
        return $blockContent;
    }

    // Ajout de l'URL de l'image
    $src = $mediaContent->getAttribute('src');
    $mediaText->getImageComponent()->setSrc($src);

    // Classes de base pour le layout
    $mediaText->addClass('grid grid-cols-1 lg:grid-cols-2');
    $mediaText->addClass('rounded-lg overflow-hidden');
    $mediaText->addClass('row-start-2 lg:row-start-1');

    // Gestion de l'alignement en fonction de la mise en page
    if (!domain_has_parent_layout($block) || domain_has_parent_layout_constrained($block)) {
        $align = $block['attrs']['align'] ?? 'default';
        $mediaText->addDecorator(new AlignDecorator($align));
    }

    // Positionnement du média
    if (!empty($block['attrs']['mediaPosition'])) {
        $mediaText->setMediaPosition($block['attrs']['mediaPosition']);
    }

    // Gestion du remplissage de l'image en arrière-plan
    if (!empty($block['attrs']['imageFill'])) {
        $mediaText->addClass('grid-rows-2 lg:grid-rows-1');
        $mediaText->getMediaContainer()->addClass('h-full');
        $mediaText->getMediaContainer()->addAttribute('style', 'background-image: url(' . $src . ');');
        $mediaText->getImageComponent()->addClass('sr-only');

        // Gestion du point focal de l'image
        if (!empty($block['attrs']['focalPoint']['x']) && !empty($block['attrs']['focalPoint']['y'])) {
            $xPoint = $block['attrs']['focalPoint']['x'] * 100;
            $yPoint = $block['attrs']['focalPoint']['y'] * 100;
            $mediaText->getMediaContainer()->addAttribute(
                'style',
                'background-position: ' . $xPoint . '% ' . $yPoint . '%; background-image: url(' . $src . ');'
            );
        }
    }

    // Alignement vertical du texte
    $verticalAlignment = $block['attrs']['verticalAlignment'] ?? 'center';
    $mediaText->setVerticalAlignmentMediaText($verticalAlignment);

    // Empilement sur mobile
    if (isset($block['attrs']['isStackedOnMobile'])) {
        $mediaText->setStackOnMobile($block['attrs']['isStackedOnMobile']);
    }

    // Couleur de fond
    if (!empty($block['attrs']['backgroundColor'])) {
        $mediaText->addDecorator(new BackgroundColorDecorator($block['attrs']['backgroundColor']));
    }

    // Couleur du texte
    if (!empty($block['attrs']['textColor'])) {
        $mediaText->addDecorator(new TextColorDecorator($block['attrs']['textColor']));
    }

    // Taille de la police
    if (!empty($block['attrs']['fontSize'])) {
        $mediaText->addDecorator(new TextFontSizeDecorator($block['attrs']['fontSize']));
    }

    // Gestion de la transformation et décoration du texte
    if (!empty($block['attrs']['style']['typography']['textTransform'])) {
        $mediaText->addDecorator(new TextTransformDecorator($block['attrs']['style']['typography']['textTransform']));
    }

    if (!empty($block['attrs']['style']['typography']['textDecoration'])) {
        $mediaText->addDecorator(new TextDecorationDecorator($block['attrs']['style']['typography']['textDecoration']));
    }

    // Couleurs des liens
    if (!empty($block['attrs']['style']['elements']['link']['color']['text'])) {
        $mediaText->addDecorator(new LinkColorDecorator($block['attrs']['style']['elements']['link']['color']['text']));
    }

    if (!empty($block['attrs']['style']['elements']['link'][':hover']['color']['text'])) {
        $mediaText->addDecorator(new LinkColorHoverDecorator(
            $block['attrs']['style']['elements']['link'][':hover']['color']['text']
        ));
    }

    // Gestion des marges et des paddings
    $paddings = [
        'top' => new PaddingTopDecorator($block['attrs']['style']['spacing']['padding']['top'] ?? 'var:preset|spacing|l'),
        'bottom' => new PaddingBottomDecorator($block['attrs']['style']['spacing']['padding']['bottom'] ?? 'var:preset|spacing|l'),
        'left' => new PaddingLeftDecorator($block['attrs']['style']['spacing']['padding']['left'] ?? 'var:preset|spacing|l'),
        'right' => new PaddingRightDecorator($block['attrs']['style']['spacing']['padding']['right'] ?? 'var:preset|spacing|l'),
    ];
    foreach ($paddings as $padding) {
        $mediaText->getContentContainer()->addDecorator($padding);
    }

    // Ajout des enfants internes
    foreach ($instance->inner_blocks as $block) {
        $mediaText->addChild($block->render());
    }

    // Retourne le rendu final du composant
    return $mediaText->getMarkup();
}
