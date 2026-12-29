<?php

// Inclusion des classes nécessaires
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Components\TokenComponent;
use Sc0rpi0V\Decorators\HasGlobalPaddingDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;

// Hook pour personnaliser le rendu du bloc post-content
add_action('render_block_core/post-content', 'domain_post_content_render', 10, 3);

/**
 * Personnalisation du rendu du bloc post-content.
 *
 * @param string   $blockContent Le contenu HTML brut du bloc.
 * @param array    $block        Les données du bloc, y compris les attributs.
 * @param WP_Block $instance     L'instance complète du bloc.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_post_content_render(
	string $blockContent,
	array $block,
	WP_Block $instance
): string {
	// Initialisation du composant personnalisé
	$component = new TokenComponent();

	// Extraction du contenu HTML interne du bloc
	$html = new InnerHtml();
	$innerHtml = $html->getInnerHtml($blockContent);

	// Ajout des classes CSS personnalisées si elles sont définies
	if (!empty($block['attrs']['className'])) {
		$component->addClass($block['attrs']['className']);
	}

	// Vérifie si un "global padding" doit être appliqué
	if (domain_has_global_padding($block)) {
		$component->addDecorator(new HasGlobalPaddingDecorator());
	}

	// Ajout de la classe par défaut pour le bloc post-content
	$component->addClass('wp-block-post-content');

	// Ajout du décorateur pour surcharger les styles de Gutenberg
	$component->addDecorator(new OverrideGutenbergDecorator($block));

	// Ajout du contenu interne comme enfant du composant
	$component->addChild($innerHtml);

	// Retourne le HTML final généré par le composant
	return $component->getMarkup();
}
