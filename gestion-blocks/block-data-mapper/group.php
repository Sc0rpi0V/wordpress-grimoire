<?php

use Sc0rpi0V\Components\IconComponent; // Composant pour gérer l'icône à intégrer dans le groupe.
use Sc0rpi0V\Components\TokenComponent; // Composant pour gérer les attributs et les décorateurs du groupe.
use Sc0rpi0V\Components\InnerHtml; // Composant pour extraire et manipuler le contenu HTML interne du bloc.
use Sc0rpi0V\Components\Tabs\TabContainerAlpineInteractor; // Composant pour appliquer les interactions Alpine.js sur le conteneur des onglets.
use Sc0rpi0V\Components\Tabs\TabPanelAlpineInteractor; // Composant pour appliquer les interactions Alpine.js sur le panneau des onglets.
use Sc0rpi0V\Components\Tabs\TabTriggerAlpineInteractor; // Composant pour appliquer les interactions Alpine.js sur le déclencheur des onglets.
use Sc0rpi0V\Decorators\AlignDecorator; // Décorateur pour gérer l'alignement du groupe.
use Sc0rpi0V\Decorators\BorderRadiusBottomLeftDecorator; // Décorateur pour gérer le rayon de la bordure en bas à gauche.
use Sc0rpi0V\Decorators\BorderRadiusBottomRightDecorator; // Décorateur pour gérer le rayon de la bordure en bas à droite.
use Sc0rpi0V\Decorators\BorderRadiusTopLeftDecorator; // Décorateur pour gérer le rayon de la bordure en haut à gauche.
use Sc0rpi0V\Decorators\BorderRadiusTopRightDecorator; // Décorateur pour gérer le rayon de la bordure en haut à droite.
use Sc0rpi0V\Decorators\GridDecorator; // Décorateur pour appliquer un système de grille (layout en colonnes).
use Sc0rpi0V\Decorators\IsStyleQuinconxDecorator; // Décorateur pour appliquer un style quinconx (une disposition de grille spécifique).
use Sc0rpi0V\Decorators\FlexDecorator; // Décorateur pour appliquer une disposition flexbox.
use Sc0rpi0V\Decorators\VerticalAlignDecorator; // Décorateur pour gérer l'alignement vertical.
use Sc0rpi0V\Decorators\HasGlobalPaddingDecorator; // Décorateur pour ajouter des espacements globaux.
use Sc0rpi0V\Decorators\HorizontalAlignDecorator; // Décorateur pour gérer l'alignement horizontal.
use Sc0rpi0V\Decorators\GridSpacingThemeDecorator; // Décorateur pour appliquer un thème de grille avec espacements.
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator; // Décorateur pour remplacer le style Gutenberg par un style personnalisé.
use Sc0rpi0V\Decorators\IsStyleOverlapDecorator; // Décorateur pour appliquer un style de superposition.
use Sc0rpi0V\Decorators\IsStyleCardDecorator; // Décorateur pour appliquer un style de carte.
use Sc0rpi0V\Decorators\GridChildDecorator; // Décorateur pour gérer les éléments enfants d'un layout de grille.
use Sc0rpi0V\Decorators\HorizontalStackDecorator; // Décorateur pour appliquer une disposition en ligne (stack horizontal).
use Sc0rpi0V\Decorators\VerticalStackDecorator; // Décorateur pour appliquer une disposition en colonne (stack vertical).
use Sc0rpi0V\Decorators\IsStyleAbsoluteWithChildrenDecorator; // Décorateur pour appliquer un style absolu avec des enfants.
use Sc0rpi0V\Decorators\IsStyleSvgParagraphDecorator; // Décorateur pour appliquer un style avec SVG dans un paragraphe.

add_action('render_block_core/group', 'domain_group_render', 10, 3);
// Ajoute une action pour personnaliser le rendu du bloc 'core/group' dans WordPress.

function domain_group_render(
    string $blockContent,
    array $block,
    WP_Block $instance
): string {
    $innerHtml = new InnerHtml(); // Crée une instance de 'InnerHtml' pour extraire l'élément du contenu HTML.
    $groupElement = $innerHtml->getElement($blockContent, 'div'); // Extrait le contenu du bloc en tant que 'div'.

    if (empty($groupElement)) {
        return ''; // Si l'élément est vide, retourne une chaîne vide.
    }

    $groupComponent = new TokenComponent(); // Crée une instance de 'TokenComponent' pour gérer le groupe.

    // Si le groupe contient des onglets, applique des interactions Alpine.js.
    if (!empty($block['attrs']['hasTabs'])) {
        $alpineInteractor = new TabContainerAlpineInteractor($groupComponent); // Applique les interactions Alpine.js pour le conteneur des onglets.
        $alpineInteractor->applyInteractions();
    }

    // Si le groupe est un déclencheur d'onglet (tab trigger), applique les interactions Alpine.js pour le déclencheur.
    if (!empty($block['attrs']['isTabTrigger']) && !empty($block['attrs']['tabId'])) {
        $alpineInteractor = new TabTriggerAlpineInteractor($groupComponent);
        $alpineInteractor->applyInteractions($block['attrs']);
    }

    // Si le groupe est un panneau d'onglet (tab panel), applique les interactions Alpine.js pour le panneau.
    if (!empty($block['attrs']['isTabPanel']) && !empty($block['attrs']['tabTriggerId'])) {
        $alpineInteractor = new TabPanelAlpineInteractor($groupComponent);
        $alpineInteractor->applyInteractions($block['attrs']);
    }

    // Gère les bordures et les rayons des coins si un arrière-plan est défini.
    if (!empty($block['attrs']['backgroundColor']) && empty($block['attrs']['style']['spacing']['padding'])) {
        $groupComponent->addClass('py-l lg:py-3xl'); // Applique un espacement spécifique en haut et en bas.
    }

    // Gère l'alignement du groupe en fonction de ses attributs et des classes existantes.
    $align = $block['attrs']['align'] ?? 'default'; // Définit l'alignement (par défaut ou défini par l'utilisateur).
    if (!domain_has_parent_layout_stack($block) && !domain_has_global_padding($block)) {
        if ($groupComponent->hasClass('alignwide')) {
            $align = 'wide';
        }
        if ($groupComponent->hasClass('alignfull')) {
            $align = 'full';
        }
        $groupComponent->addDecorator(new AlignDecorator($align)); // Applique le décorateur d'alignement.
    }

    // Applique des décorateurs spécifiques pour les styles 'overlap' et 'card'.
    if ($groupComponent->hasClass('is-style-overlap')) {
        $position = str_replace('is-style-overlap ', '', $block['attrs']['className']) ?? 'position-top-left';
        $groupComponent->addDecorator(new IsStyleOverlapDecorator($position)); // Applique le style de superposition.
    }

    if ($groupComponent->hasClass('is-style-card')) {
        $groupComponent->addDecorator(new IsStyleCardDecorator()); // Applique le style 'card'.
        // Applique des espacements supplémentaires pour le style 'card'.
        if (empty($block['attrs']['style']['spacing']['blockGap'])) {
            $groupComponent->addClass('py-m lg:py-l');
        }
    }

    // Applique des décorateurs de bordure pour chaque coin si un arrière-plan est défini.
    if (!empty($block['attrs']['backgroundColor']) && $align !== 'full') {
        $borderRadius = 'media'; // Définit le rayon global ou 'media' par défaut.
        $borderRadiusTopRight = $block['attrs']['style']['border']['radius']['topRight'] ?? $borderRadius;
        $groupComponent->addDecorator(new BorderRadiusTopRightDecorator($borderRadiusTopRight));
        // Répète pour les autres coins...
    }

    // Gère les styles absolus si appliqué.
    if ($groupComponent->hasClass('is-style-absolute-with-children')) {
        $groupComponent->addDecorator(new IsStyleAbsoluteWithChildrenDecorator());
    }

    // Gère les différentes mises en page (grille, flex).
    switch ($block['attrs']['layout']['type']) {
        case 'grid': // Si la mise en page est de type 'grid', prépare les décorateurs de grille.
            $groupComponent = prepare_grid_decorator($groupComponent, $block);
            break;
        case 'flex': // Si la mise en page est de type 'flex', prépare les décorateurs de flexbox.
            $groupComponent = prepare_flex_decorator($groupComponent, $block);
            break;
    }

    // Applique un décorateur pour remplacer le style Gutenberg si nécessaire.
    $groupComponent->addDecorator(new OverrideGutenbergDecorator($block));

    // Ajoute les blocs internes (s'il y en a) au groupe.
    foreach ($instance->inner_blocks as $innerBlock) {
        $groupComponent->addChild($innerBlock->render());
    }

    // Si le style 'svg-paragraph' est appliqué, ajoute un SVG (monogramme).
    if ($groupComponent->hasClass('is-style-svg-paragraph')) {
        $groupComponent->addDecorator(new IsStyleSvgParagraphDecorator());
        $icon = new IconComponent('monogram_domain'); // Ajoute un monogramme SVG.
        $groupComponent->addChild($icon->getMarkup());
    }

    return $groupComponent->getMarkup(); // Retourne le rendu final du groupe.
}

function prepare_grid_decorator($component, $block)
{
	$columnCount = $block['attrs']['layout']['columnCount'] ?? 3;
	$minimumColumnWidth = $block['attrs']['layout']['minimumColumnWidth'] ?? 12;

	if (!empty($columnCount)) {
		$component->addDecorator(new GridDecorator($columnCount));
		$component->addDecorator(new GridChildDecorator());
	}

	if ($component->hasClass('is-style-quinconx')) {
		$component->addDecorator(new IsStyleQuinconxDecorator());
	}

	if ($component->hasClass('is-style-default')) {
		$component->addDecorator(new GridSpacingThemeDecorator());
	}

	return $component;
}

function prepare_flex_decorator($component, $block)
{
	$justifyContent = $block['attrs']['layout']['justifyContent'] ?? 'left';
	$verticalAlignment = $block['attrs']['layout']['verticalAlignment'] ?? 'top';

	$orientation = $block['attrs']['layout']['orientation'] ?? 'horizontal';
	$component->addDecorator(new FlexDecorator($orientation));

	if (
		$orientation === 'horizontal' &&
		empty($block['attrs']['style']['spacing']['blockGap'])
	) {
		$component->addClass('gap-1');
	}

	if (!empty($block['attrs']['backgroundColor'])) {
		$component->addClass('rounded-lg');
	}

	if (!empty($verticalAlignment) && $orientation === 'horizontal') {
		$component->addDecorator(new VerticalAlignDecorator($verticalAlignment));
	}

	if (!empty($justifyContent) && $orientation === 'horizontal') {
		$component->addDecorator(new HorizontalAlignDecorator($justifyContent));
	}

	if (!empty($verticalAlignment) && $orientation === 'vertical') {
		$component->addDecorator(new VerticalStackDecorator($verticalAlignment));
	}

	if (!empty($justifyContent) && $orientation === 'vertical') {
		$component->addDecorator(new HorizontalStackDecorator($justifyContent));
	}

	return $component;
}
