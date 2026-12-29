<?php

use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Components\TokenComponent;
use Sc0rpi0V\Decorators\AlignDecorator;
use Sc0rpi0V\Decorators\FlexDecorator;
use Sc0rpi0V\Decorators\HorizontalAlignDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;
use Sc0rpi0V\Decorators\BlockGapDecorator;
use Sc0rpi0V\Decorators\PaddingTopDecorator;

add_action(
	'render_block_core/query-pagination',
	'domain_query_pagination_render',
	10,
	3
);

/**
 * Personnalisation du rendu du bloc query-pagination.
 *
 * @param string $blockContent Le contenu HTML brut du bloc.
 * @param array  $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_query_pagination_render(string $blockContent, array $block): string
{
	// Créer un composant TokenComponent pour gérer le rendu du bloc
	$component = new TokenComponent();
	// Créer une instance d'InnerHtml pour analyser le contenu du bloc
	$innerHtml = new InnerHtml();
	$htmlContent = $innerHtml->getInnerHtml($blockContent);

	// Ajouter des décorateurs pour aligner et styliser le composant
	$component->addDecorator(new AlignDecorator('default'));
	$component->addClass('wp-block-query-pagination');
	$component->addClass('w-fit');

	// Récupérer l'orientation de la mise en page (horizontal ou vertical) depuis les attributs du bloc
	$orientation = $block['attrs']['layout']['orientation'] ?? 'horizontal';
	if (!empty($orientation)) {
		$component->addDecorator(new FlexDecorator($orientation));  // Ajouter un décorateur Flex
	}

	// Récupérer l'alignement horizontal des éléments depuis les attributs du bloc (par exemple, gauche, droite, centre)
	$justifyContent = $block['attrs']['layout']['justifyContent'] ?? 'left';
	if (!empty($justifyContent)) {
		$component->addDecorator(new HorizontalAlignDecorator($justifyContent));  // Décorateur pour l'alignement horizontal
	}

	// Ajouter des espacements entre les éléments du bloc
	$component->addDecorator(new BlockGapDecorator('var:preset|spacing|xl'));
	$component->addDecorator(new PaddingTopDecorator('var:preset|spacing|2xl'));

	// Ajouter le contenu HTML du bloc dans le composant
	$component->addChild($htmlContent);
	// Appliquer un décorateur pour surcharger les styles de Gutenberg
	$component->addDecorator(new OverrideGutenbergDecorator($block));

	// Retourner le rendu final du bloc avec les décorateurs appliqués
	return $component->getMarkup();
}
