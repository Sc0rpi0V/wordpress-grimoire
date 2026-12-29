<?php

use Sc0rpi0V\Components\HrComponent;
use Sc0rpi0V\Decorators\AlignDecorator;
use Sc0rpi0V\Decorators\BorderColorDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;

add_action('render_block_core/separator', 'domain_separator_render', 10, 3);

/**
 * Personnalisation du rendu du bloc separator.
 *
 * @param string    $blockContent Le contenu HTML brut du bloc.
 * @param array     $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_separator_render(string $blockContent, array $block): string
{
    // Créer une instance du composant HrComponent pour gérer le rendu de la ligne de séparation
    $separatorComponent = new HrComponent();

    // Ajouter des classes CSS de base pour la ligne de séparation (taille et style)
    $separatorComponent->addClass('h-px w-full block');

    // Si le bloc a une classe CSS personnalisée, l'ajouter
    if (!empty($block['attrs']['className'])) {
        $separatorComponent->addClass($block['attrs']['className']);
    }

    // Si le bloc a une couleur de fond spécifiée, l'ajouter comme décorateur pour changer la couleur de la bordure
    if (!empty($block['attrs']['backgroundColor'])) {
        $separatorComponent->addDecorator(
            new BorderColorDecorator($block['attrs']['backgroundColor'])
        );
    }

    // Vérifier si le bloc a un parent ou si son layout est contraint (utilisé pour ajuster l'alignement)
    if (
        !domain_has_parent_layout($block) ||
        domain_has_parent_layout_constrained($block)
    ) {
        // Récupérer l'alignement du bloc ou définir un alignement par défaut
        $align = $block['attrs']['align'] ?? 'default';
        // Appliquer un décorateur pour l'alignement
        $separatorComponent->addDecorator(new AlignDecorator($align));
    }

    // Appliquer un décorateur pour surcharger les styles par défaut de Gutenberg
    $separatorComponent->addDecorator(new OverrideGutenbergDecorator($block));

    // Retourner le HTML personnalisé du composant avec tous les décorateurs appliqués
    return $separatorComponent->getMarkup();
}
