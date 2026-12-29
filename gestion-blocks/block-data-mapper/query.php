<?php

use Sc0rpi0V\Components\QueryComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\AlignDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;

add_action('render_block_core/query', 'domain_query_render', 10, 3);

/**
 * Personnalisation du rendu du bloc query.
 *
 * @param string $blockContent Le contenu HTML brut du bloc.
 * @param array  $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_query_render(string $blockContent, array $block): string
{
	// Créer un composant QueryComponent pour gérer le rendu du bloc
	$queryComponent = new QueryComponent();
	// Créer une instance d'InnerHtml pour analyser le contenu du bloc
	$innerHtml = new InnerHtml();
	$htmlContent = $innerHtml->getInnerHtml($blockContent);

	// Ajouter le contenu HTML du bloc au composant
	$queryComponent->addChild($htmlContent);

	// Récupérer l'alignement du bloc depuis ses attributs
	$align = $block['attrs']['align'] ?? '';  // Attribut d'alignement, comme "left", "center", "right"
	if (!empty($align)) {
		// Si un alignement est défini, ajouter un décorateur d'alignement
		$queryComponent->addDecorator(new AlignDecorator($align));
	}

	// Appliquer un décorateur pour surcharger les styles de Gutenberg
	$queryComponent->addDecorator(new OverrideGutenbergDecorator($block));

	// Retourner le rendu final du bloc avec les décorateurs appliqués
	return $queryComponent->getMarkup();
}
