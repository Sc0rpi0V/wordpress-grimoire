<?php

// Inclusion des classes nécessaires
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Components\LinkComponent;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;
use Sc0rpi0V\Components\IconComponent;
use Sc0rpi0V\Decorators\IconDecorator;
use Sc0rpi0V\Decorators\TextColorDecorator;
use Sc0rpi0V\Components\TokenComponent;

// Hook pour personnaliser le rendu du bloc query-pagination-next
add_action(
	'render_block_core/query-pagination-next',
	'domain_query_pagination_next_render',
	10,
	3
);

/**
 * Personnalisation du rendu du bloc query-pagination-next.
 *
 * @param string $blockContent Le contenu HTML brut du bloc.
 * @param array  $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_query_pagination_next_render(
	string $blockContent,
	array $block
): string {
	// Création d'une instance du composant LinkComponent
	$component = new LinkComponent();
	// Initialisation de la récupération du contenu HTML interne
	$innerHtml = new InnerHtml();

	// Récupérer l'élément <a> du contenu du bloc
	$linkElement = $innerHtml->getElement($blockContent, 'a');

	// Si un lien est trouvé, extraire l'URL du lien
	if ($linkElement !== null) {
		$link = $linkElement->getAttribute('href');

		// Si l'URL du lien n'est pas vide, l'ajouter au composant LinkComponent
		if (!empty($link)) {
			$component->setHref($link);
		}
	}

	// Ajout de la classe CSS wp-block-query-pagination-next
	$component->addClass('wp-block-query-pagination-next');

	// Appliquer un décorateur pour définir la couleur du texte
	$component->addDecorator(new TextColorDecorator('secondary-500'));

	// Ajouter un décorateur pour l'icône
	$component->addDecorator(new IconDecorator());

	// Ajouter un attribut aria-label pour améliorer l'accessibilité
	$component->addAttribute('aria-label', 'Page suivante');

	// Création d'un composant TokenComponent pour le texte caché destiné à l'accessibilité
	$spanComponent = new TokenComponent();
	$spanComponent->setTagName('span');  // Utiliser un tag <span>
	$spanComponent->addClass('sr-only');  // Ajouter la classe 'sr-only' pour rendre le texte invisible visuellement, mais accessible
	$spanComponent->addChild('Page suivante');  // Ajouter le texte 'Page suivante' pour l'accessibilité

	// Ajouter le texte caché au composant LinkComponent
	$component->addChild($spanComponent->getMarkup());

	// Créer un composant IconComponent pour ajouter une icône (flèche vers la droite)
	$iconComponent = new IconComponent('arrow_right');

	// Ajouter l'icône au composant LinkComponent
	$component->addChild($iconComponent->getMarkup());

	// Ajouter un décorateur pour surcharger les styles de Gutenberg
	$component->addDecorator(new OverrideGutenbergDecorator($block));

	// Retourner le rendu final du composant
	return $component->getMarkup();
}
