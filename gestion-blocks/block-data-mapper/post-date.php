<?php

// Inclusion des classes nécessaires
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Components\TokenComponent;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;

// Hook pour personnaliser le rendu du bloc post-date
add_action('render_block_core/post-date', 'domain_post_date_render', 10, 3);

/**
 * Personnalisation du rendu du bloc post-date.
 *
 * @param string   $blockContent Le contenu HTML brut du bloc.
 * @param array    $block        Les données du bloc, y compris les attributs.
 * @param WP_Block $instance     L'instance complète du bloc.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_post_date_render(string $blockContent, array $block): string {
	// Initialisation du composant personnalisé
	$component = new TokenComponent();

	// Extraction du contenu HTML interne du bloc
	$innerHtml = new InnerHtml();
	$htmlContent = $innerHtml->getInnerHtml($blockContent);

	// Ajout de la classe CSS pour le bloc post-date
	$component->addClass('wp-block-post-date');

	// Application d'un décorateur pour surcharger les styles par défaut de Gutenberg
	$component->addDecorator(new OverrideGutenbergDecorator($block));

	// Ajout du contenu interne comme enfant du composant
	$component->addChild($htmlContent);

	// Retourne le HTML final généré par le composant
	return $component->getMarkup();
}
