<?php

use Sc0rpi0V\Components\CoverCompoundComponent; // Composant pour gérer le bloc de couverture.
use Sc0rpi0V\Decorators\AlignDecorator; // Décorateur pour appliquer l'alignement du bloc.
use Sc0rpi0V\Decorators\BackgroundColorDecorator; // Décorateur pour appliquer une couleur de fond à l'overlay.
use Sc0rpi0V\Decorators\BorderRadiusDecorator; // Décorateur pour appliquer un rayon de bordure au bloc.
use Sc0rpi0V\Decorators\HorizontalAlignDecorator; // Décorateur pour appliquer un alignement horizontal.
use Sc0rpi0V\Decorators\MediaSpacingDecorator; // Décorateur pour gérer l'espacement autour du média.
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator; // Décorateur pour personnaliser les styles de Gutenberg.
use Sc0rpi0V\Decorators\VerticalAlignDecorator; // Décorateur pour appliquer un alignement vertical.
use Sc0rpi0V\Decorators\IsStyleCptsDecorator; // Décorateur pour le style spécifique des témoignages.
use Sc0rpi0V\Components\InnerHtml; // Composant pour extraire et gérer le HTML interne du bloc.
use Sc0rpi0V\Decorators\CoverOverlayDecorator; // Décorateur pour ajouter un overlay (superposition) au bloc.
use Sc0rpi0V\Decorators\OpacityDecorator; // Décorateur pour gérer l'opacité de l'overlay.
use Sc0rpi0V\Decorators\GradientDecorator; // Décorateur pour appliquer un dégradé à l'overlay.

add_action('render_block_core/cover', 'domain_cover_render', 10, 3);
// Action qui personnalise le rendu du bloc "cover" (couverture) dans Gutenberg.

function domain_cover_render(
	string $blockContent,
	array $block,
	WP_Block $instance
): string {
	// Crée une instance du composant de couverture.
	$coverComponent = new CoverCompoundComponent();

	// Instancie un composant pour récupérer le contenu HTML interne du bloc.
	$innerHtml = new InnerHtml();
	$imageElement = $innerHtml->getElement($blockContent, 'img');

	// Si une image est présente, définit l'attribut "alt" de l'image sur le composant de couverture.
	if ($imageElement !== null) {
		$alt = $imageElement->getAttribute('alt') ?? '';
		if (!empty($alt)) {
			$coverComponent->getImageComponent()->setAlt($alt);
		}
	}

	// Ajoute une classe CSS pour l'intérieur du conteneur.
	$coverComponent->getInnerContainer()->addClass('p-l');

	// Récupère l'alignement du bloc (par défaut, "default").
	$align = $block['attrs']['align'] ?? 'default';

	// Applique l'alignement si le bloc ne fait pas partie d'une disposition contrainte.
	if (
		!domain_has_parent_layout($block) ||
		domain_has_parent_layout_constrained($block)
	) {
		$coverComponent->addDecorator(new AlignDecorator($align));
	}

	// Ajoute un décorateur pour gérer l'espacement autour du média dans le bloc de couverture.
	$coverComponent->addDecorator(new MediaSpacingDecorator());

	// Ajoute des classes CSS pour gérer la taille maximale et l'affichage flex.
	$coverComponent->getInnerContainer()->addClass('max-w-default');
	$coverComponent->addClass('flex');

	// Si aucune hauteur minimale n'est définie, ajoute la classe "min-h-min" pour garantir un rendu correct.
	if (!str_contains(join(' ', $coverComponent->getClasses()), 'min-h-')) {
		$coverComponent->addClass('min-h-min');
	}

	// Si la position du contenu est définie, applique l'alignement vertical et horizontal.
	if (!empty($block['attrs']['contentPosition'])) {
		$splitted = explode(' ', $block['attrs']['contentPosition']);
		$verticalAlign = $splitted[0];
		$horizontalAlign = $splitted[1];

		// Applique le décorateur d'alignement vertical et horizontal.
		$coverComponent->addDecorator(new VerticalAlignDecorator($verticalAlign));
		if ($verticalAlign === 'bottom') {
			$coverComponent->addClass('pt-5xl'); // Ajoute un padding top spécifique pour l'alignement "bottom".
		}

		$coverComponent->addDecorator(new HorizontalAlignDecorator($horizontalAlign));
	}

	// Si l'alignement n'est pas "full", applique des classes pour gérer l'overflow et les bordures arrondies.
	if ($align !== 'full') {
		$coverComponent->addClass('overflow-hidden');
		$coverComponent->addDecorator(new BorderRadiusDecorator('media'));
	}

	// Si une URL de fond est définie, l'applique comme image de fond.
	if (!empty($block['attrs']['url'])) {
		$coverComponent->setBackgroundImage($block['attrs']['url']);
	}

	// Si l'option "useFeaturedImage" est activée, applique l'image en vedette du post comme fond.
	if (!empty($block['attrs']['useFeaturedImage'])) {
		$coverComponent->setBackgroundImage(get_the_post_thumbnail_url());
	}

	// Si un type de fond est défini, l'applique au composant.
	if (!empty($block['attrs']['backgroundType'])) {
		$coverComponent->setBackgroundType($block['attrs']['backgroundType']);
	}

	// Si une couleur d'overlay est définie, applique-la avec le décorateur "BackgroundColorDecorator".
	if (!empty($block['attrs']['overlayColor'])) {
		$coverComponent->addDecorator(
			new BackgroundColorDecorator($block['attrs']['overlayColor'])
		);
	}

	// Applique un décorateur pour gérer l'overlay de couverture.
	$coverComponent
		->getBackgroundDimContainer()
		->addDecorator(new CoverOverlayDecorator());

	// Si un dégradé est défini pour l'overlay, applique-le avec le décorateur "GradientDecorator".
	if (!empty($block['attrs']['gradient'])) {
		$overlayColor = $block['attrs']['gradient'];
		$coverOverlayDecorator = new GradientDecorator($overlayColor);
		$coverComponent
			->getBackgroundDimContainer()
			->addDecorator($coverOverlayDecorator);
	}

	// Si un ratio de dim (opacité) est défini, applique-le avec le décorateur "OpacityDecorator".
	if (!empty($block['attrs']['dimRatio'])) {
		$coverComponent
			->getBackgroundDimContainer()
			->addDecorator(new OpacityDecorator($block['attrs']['dimRatio']));
	}

	// Si l'option "isRepeated" est activée, le fond se répète.
	if (!empty($block['attrs']['isRepeated'])) {
		$coverComponent->setRepeated($block['attrs']['isRepeated']);
	}

	// Si l'option "hasParallax" est activée, applique l'effet de parallaxe.
	if (!empty($block['attrs']['hasParallax'])) {
		$coverComponent->setParallax($block['attrs']['hasParallax']);
	}

	// Si des classes supplémentaires sont définies, les ajoute au composant.
	if (!empty($block['attrs']['className'])) {
		$coverComponent->addClass($block['attrs']['className']);
	}

	// Si le style "is-style-cpts" est appliqué, gère un alignement particulier et applique un décorateur spécifique.
	if ($coverComponent->hasClass('is-style-cpts')) {
		if ($verticalAlign === 'bottom') {
			$coverComponent->removeClass('pt-5xl'); // Supprime le padding top spécifique si l'alignement est "bottom".
		}
		$coverComponent->addDecorator(new IsStyleCptsDecorator());
	}

	// Applique un décorateur pour remplacer les styles par défaut de Gutenberg par des styles personnalisés.
	$coverComponent->addDecorator(new OverrideGutenbergDecorator($block));

	// Ajoute chaque "inner block" (bloc interne) au composant de couverture.
	foreach ($instance->inner_blocks as $innerBlock) {
		$coverComponent->addChild($innerBlock->render());
	}

	// Retourne le HTML final généré pour le bloc de couverture, incluant les décorateurs et le contenu.
	return $coverComponent->getMarkup();
}
