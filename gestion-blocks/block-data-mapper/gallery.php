<?php

use Sc0rpi0V\Components\GalleryCompoundComponent; // Composant pour gérer le rendu de la galerie.
use Sc0rpi0V\Decorators\AlignDecorator; // Décorateur pour définir l'alignement de la galerie.
use Sc0rpi0V\Decorators\ColumnDecorator; // Décorateur pour définir le nombre de colonnes dans la galerie.

add_action('render_block_core/gallery', 'domain_gallery_render', 10, 3);
// Ajoute une action qui modifie le rendu des blocs 'core/gallery'. Cette fonction sera exécutée chaque fois qu'un bloc de type 'gallery' est rendu.

function domain_gallery_render(
    string $blockContent,
    array $block,
    WP_Block $instance
): string {
    // Crée une instance du composant 'GalleryCompoundComponent' pour gérer la galerie.
    $galleryCompoundComponent = new GalleryCompoundComponent();

    // Si un alignement est spécifié dans les attributs du bloc, applique le décorateur pour l'alignement.
    if (!empty($block['attrs']['align'])) {
        $galleryCompoundComponent->addDecorator(
            new AlignDecorator($block['attrs']['align']) // Applique l'alignement à la galerie (par exemple, 'center', 'left', 'right').
        );
    }

    // Si le nombre de colonnes est spécifié dans les attributs du bloc, applique le décorateur pour les colonnes.
    if (!empty($block['attrs']['columns'])) {
        $galleryCompoundComponent->addDecorator(
            new ColumnDecorator($block['attrs']['columns']) // Applique le nombre de colonnes à la galerie (par exemple, 2, 3, etc.).
        );
    }

    // Si le bloc contient des blocs internes (comme des images), ajoute-les à la galerie.
    if (!empty($instance->inner_blocks)) {
        foreach ($instance->inner_blocks as $innerBlock) {
            // Ajoute chaque bloc interne rendu à la galerie en tant qu'enfant.
            $galleryCompoundComponent->addChild($innerBlock->render());
        }
    }

    // Retourne le rendu final du composant 'GalleryCompoundComponent' avec les décorateurs appliqués.
    return $galleryCompoundComponent->getMarkup();
}
