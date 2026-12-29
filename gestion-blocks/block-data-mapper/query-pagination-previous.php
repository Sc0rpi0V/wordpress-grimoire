<?php

use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Components\LinkComponent;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;
use Sc0rpi0V\Components\IconComponent;
use Sc0rpi0V\Decorators\IconDecorator;
use Sc0rpi0V\Decorators\TextColorDecorator;
use Sc0rpi0V\Components\TokenComponent;

add_action(
	'render_block_core/query-pagination-previous',
	'domain_query_pagination_previous_render',
	10,
	3
);

/**
 * Personnalisation du rendu du bloc query-pagination-previous.
 *
 * @param string $blockContent Le contenu HTML brut du bloc.
 * @param array  $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_query_pagination_previous_render(
	string $blockContent,
	array $block
): string {
	// Création d'une instance du composant LinkComponent pour gérer le lien
	$component = new LinkComponent();
	// Initialisation de la récupération du contenu HTML interne du bloc
	$innerHtml = new InnerHtml();

	// Extraire l'élément de lien <a> du contenu brut
	$linkElement = $innerHtml->getElement($blockContent, 'a');

	// Si un lien <a> est trouvé dans le contenu
	if ($linkElement !== null) {
		$link = $linkElement->getAttribute('href');  // Récupérer l'URL du lien

		if (!empty($link)) {
			// Si l'URL n'est pas vide, assigner l'URL au composant LinkComponent
			$component->setHref($link);
		}
	}

	// Ajouter la classe CSS pour la pagination
	$component->addClass('wp-block-query-pagination-right');
	// Ajouter un décorateur pour changer la couleur du texte
	$component->addDecorator(new TextColorDecorator('secondary-500'));
	// Ajouter un décorateur pour une icône (flèche)
	$component->addDecorator(new IconDecorator());
	// Ajouter un attribut d'accessibilité 'aria-label' pour la page précédente
	$component->addAttribute('aria-label', 'Page précédente');

	// Créer un composant TokenComponent pour ajouter du texte caché pour les lecteurs d'écran
	$spanComponent = new TokenComponent();
	$spanComponent->setTagName('span');
	$spanComponent->addClass('sr-only');  // Cacher l'élément visuellement, mais le rendre accessible
	$spanComponent->addChild('Page précédente');  // Le texte caché

	// Ajouter le composant TokenComponent au lien principal
	$component->addChild($spanComponent->getMarkup());

	// Ajouter l'icône de la flèche gauche
	$iconComponent = new IconComponent('arrow_left');
	$component->addChild($iconComponent->getMarkup());

	// Ajouter un décorateur pour surcharger les styles de Gutenberg
	$component->addDecorator(new OverrideGutenbergDecorator($block));

	// Retourner le HTML personnalisé généré pour ce composant
	return $component->getMarkup();
}
