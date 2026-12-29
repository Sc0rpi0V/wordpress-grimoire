<?php

use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Components\LinkComponent;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;
use Sc0rpi0V\Decorators\TextColorDecorator;
use Sc0rpi0V\Components\TokenComponent;
use Sc0rpi0V\Decorators\IconDecorator;
use Sc0rpi0V\Decorators\FontWeightDecorator;
use Sc0rpi0V\Decorators\TextFontSizeDecorator;

add_action(
	'render_block_core/query-pagination-numbers',
	'domain_query_pagination_numbers_render',
	10,
	3
);

/**
 * Personnalisation du rendu du bloc query-pagination-numbers.
 *
 * @param string $blockContent Le contenu HTML brut du bloc.
 * @param array  $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_query_pagination_numbers_render(
	string $blockContent,
	array $block
): string {
	// Création d'une instance du composant TokenComponent pour contenir le résultat final
	$component = new TokenComponent();
	// Initialisation de la récupération du contenu HTML interne
	$innerHtml = new InnerHtml();

	// Récupérer tout le contenu interne du bloc
	$content = $innerHtml->getInnerHtml($blockContent);

	// Récupérer tous les éléments du contenu
	$elements = $innerHtml->getElements($content);

	// Parcours des éléments extraits du contenu HTML
	foreach ($elements as $element) {
		// Si l'élément est un lien <a>
		if ($element->tagName === 'a') {
			// Créer un composant pour le lien
			$linkComponent = new LinkComponent();
			$link = $element->getAttribute('href');
			$linkComponent->setHref($link);
			$linkComponent->addClass('page-numbers');  // Ajouter la classe CSS 'page-numbers'
			$linkComponent->addDecorator(new IconDecorator());  // Ajouter une icône (si nécessaire)
			$linkComponent->addChild($element->textContent);  // Ajouter le texte du lien
			$component->addChild($linkComponent->getMarkup());  // Ajouter le lien au composant principal
		}

		// Si l'élément est un span (utilisé pour la page actuelle)
		if ($element->tagName === 'span') {
			// Créer un composant TokenComponent pour le span
			$spanComponent = new TokenComponent();
			$spanComponent->setTagName('span');
			$spanComponent->addAttribute('aria-current', 'page');  // Attribut pour indiquer la page actuelle

			// Si l'élément représente la page actuelle, appliquer un style spécifique
			if ($element->getAttribute('aria-current') === 'page') {
				$spanComponent->addDecorator(new TextColorDecorator('secondary-500'));  // Changer la couleur du texte
			}

			$spanComponent->addDecorator(new IconDecorator());  // Ajouter une icône (si nécessaire)
			$spanComponent->addChild($element->textContent);  // Ajouter le texte du span
			$component->addChild($spanComponent->getMarkup());  // Ajouter le span au composant principal
		}
	}

	// Ajouter des décorateurs globaux au composant principal
	$component->addClass('wp-block-query-pagination-numbers flex');  // Ajouter la classe CSS et rendre le layout flexible
	$component->addDecorator(new TextColorDecorator('deep-900'));  // Définir la couleur du texte
	$component->addDecorator(new FontWeightDecorator('700'));  // Appliquer une police en gras

	// Appliquer un décorateur pour surcharger les styles par défaut de Gutenberg
	$component->addDecorator(new OverrideGutenbergDecorator($block));

	// Retourner le rendu final du composant
	return $component->getMarkup();
}
