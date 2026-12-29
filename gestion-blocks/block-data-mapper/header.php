<?php

use Sc0rpi0V\Decorators\BackgroundColorDecorator;
use Sc0rpi0V\Decorators\HasGlobalPaddingDecorator;

// Filtre de rendu du bloc pour ajouter des classes CSS au bloc 'core/template-part' spécifique à l'en-tête
add_filter('render_block_data', 'addHeaderClasses', 10, 2);

function addHeaderClasses(array $block, array $block_context): array
{
    // Vérifier si le bloc est un 'template-part' et si le slug est 'header'
    if (
        $block['blockName'] === 'core/template-part' &&
        isset($block['attrs']['slug']) &&
        $block['attrs']['slug'] === 'header'
    ) {
        // Créer un décorateur pour la couleur de fond, ici avec la couleur 'primary-950'
        $backgroundDecorator = new BackgroundColorDecorator('primary-950');
        // Ajouter la classe du décorateur à un tableau de classes
        $classes[] = $backgroundDecorator->getClassName();

        // Créer un décorateur pour l'ajout de padding global
        $hasGloblaPaddingDecorator = new HasGlobalPaddingDecorator();
        // Ajouter la classe associée au décorateur
        $classes[] = $hasGloblaPaddingDecorator->getClassName();

        // Ajouter des classes supplémentaires pour le style spécifique de l'en-tête
        $classes[] = 'h-[80px] md:h-auto relative z-[100]'; // Hauteur et positionnement pour l'en-tête

        // Cibler le premier bloc de groupe et l'appliquer des styles spécifiques
        $classes[] = '[&_.wp-block-group:first-child]:max-w-wide'; // Largeur maximale du groupe
        $classes[] = '[&_.wp-block-group:first-child]:mx-auto'; // Centrage horizontal du groupe

        // Ajouter du padding vertical au premier groupe
        $classes[] = '[&_.wp-block-group:first-child]:py-4';

        // Cacher certains blocs de groupe au niveau des enfants directs, sauf en grand écran (lg)
        $classes[] = '[&_.wp-block-group_>_.wp-block-group]:hidden'; // Cacher sur les petits écrans
        $classes[] = '[&_.wp-block-group_>_.wp-block-group]:lg:flex'; // Afficher en flex sur grands écrans
        $classes[] = '[&_.wp-block-group_>_.wp-block-group]:mx-0'; // Marges horizontales nulles

        // Appliquer un espacement spécifique aux boutons dans un groupe
        $classes[] = '[&_.wp-block-group_>_.wp-block-group_>_.wp-block-buttons]:gap-1'; // Gap entre les boutons
        $classes[] = '[&_.wp-block-group_>_.wp-block-group_.wp-element-button]:font-normal'; // Style des boutons
        $classes[] = '[&_.wp-block-group_>_.wp-block-group_.wp-element-button]:no-underline'; // Pas de soulignement sur les boutons
        $classes[] = '[&_.wp-block-group_>_.wp-block-group_.wp-element-button]:rounded-full'; // Boutons arrondis
        $classes[] = '[&_.wp-block-group_>_.wp-block-group_.wp-element-button]:px-5.5'; // Padding horizontal
        $classes[] = '[&_.wp-block-group_>_.wp-block-group_.wp-element-button]:py-2.5'; // Padding vertical

        // Ajouter les classes existantes définies par l'utilisateur dans les attributs du bloc
        if (!empty($block['attrs']['className'])) {
            $classes[] = $block['attrs']['className'];
        }

        // Fusionner toutes les classes dans une seule chaîne et les attribuer au bloc
        $block['attrs']['className'] = implode(' ', $classes);
    }

    return $block;
}
