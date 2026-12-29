<?php

use Sc0rpi0V\Components\TokenComponent; // Composant pour gérer la logique d'un "token" ou conteneur de colonne.
use Sc0rpi0V\Components\InnerHtml; // Utilisé pour manipuler le HTML du bloc.
use Sc0rpi0V\Decorators\IsStyleCardDecorator; // Décorateur pour gérer le style "card".
use Sc0rpi0V\Decorators\FlexBasisDecorator; // Décorateur pour appliquer un `flex-basis` personnalisé.
use Sc0rpi0V\Decorators\HasGlobalPaddingDecorator; // Décorateur pour appliquer des marges/paddings globaux.
use Sc0rpi0V\Decorators\IsStyleFirstChildDecorator; // Décorateur pour gérer le style "premier enfant".
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator; // Décorateur pour surcharger les styles de Gutenberg.
use Sc0rpi0V\Decorators\IsStyleEmbedSlideDecorator; // Décorateur pour le style des slides dans des embeds.
use Sc0rpi0V\Decorators\BorderTopWidthDecorator; // Décorateur pour définir la largeur de la bordure supérieure.
use Sc0rpi0V\Decorators\BorderBottomWidthDecorator; // Décorateur pour définir la largeur de la bordure inférieure.
use Sc0rpi0V\Decorators\BorderLeftWidthDecorator; // Décorateur pour définir la largeur de la bordure gauche.
use Sc0rpi0V\Decorators\BorderRightWidthDecorator; // Décorateur pour définir la largeur de la bordure droite.
use Sc0rpi0V\Decorators\BorderWidthDecorator; // Décorateur pour définir une largeur de bordure globale.
use Sc0rpi0V\Decorators\BorderTopColorDecorator; // Décorateur pour définir la couleur de la bordure supérieure.
use Sc0rpi0V\Decorators\BorderRightColorDecorator; // Décorateur pour définir la couleur de la bordure droite.
use Sc0rpi0V\Decorators\BorderLeftColorDecorator; // Décorateur pour définir la couleur de la bordure gauche.
use Sc0rpi0V\Decorators\BorderBottomColorDecorator; // Décorateur pour définir la couleur de la bordure inférieure.

add_action('render_block_core/column', 'domain_column_render', 10, 3);
// Cette fonction personnalise le rendu du bloc "column" dans Gutenberg.

function domain_column_render(string $blockContent, array $block): string {
	// Création d'un composant colonne personnalisé.
	$columnComponent = new TokenComponent();

	$innerHtml = new InnerHtml(); // Permet de manipuler le contenu HTML brut du bloc.
	$columnElement = $innerHtml->getElement($blockContent, 'div'); // Recherche l'élément `<div>` dans le HTML.

	if (empty($columnElement)) {
		// Si aucun élément `<div>` n'est trouvé, retourne le contenu original.
		return $blockContent;
	}

	// Ajout de classes CSS pour configurer le comportement de la colonne.
	$columnComponent->addClass(
		'basis-0 flex-grow min-w-0 w-full overflow-wrap-break-word word-break-break-word'
	);

	$class = $columnElement->getAttribute('class'); // Récupère les classes CSS de l'élément `<div>`.

	$layout = $block['attrs']['layout']['type'] ?? ''; // Récupère le type de layout, s'il est défini.

	if (!empty($class)) {
		// Ajoute les classes CSS existantes à la colonne personnalisée.
		$columnComponent->addClass($class);
	}

	if (!empty($block['attrs']['className'])) {
		// Ajoute les classes CSS définies dans les attributs du bloc.
		$columnComponent->addClass($block['attrs']['className']);
	}

	$backgroundColor = $block['attrs']['backgroundColor'] ?? ''; // Vérifie si une couleur de fond est définie.

	if (!empty($backgroundColor)) {
		// Si une couleur de fond est définie, applique des marges internes globales et un style arrondi.
		$columnComponent->addClass('px-global-padding py-global-padding');
		$columnComponent->addClass('rounded-lg');
		$columnComponent->addClass(
			'[&_>_.alignfull:first-child]:-mt-global-padding'
		);
		$columnComponent->addClass(
			'[&_>_.alignfull:last-child]:-mb-global-padding'
		);
		$columnComponent->addClass(
			'[&_>_.alignfull_>iframe]:rounded-tl-media [&_>_.alignfull_>iframe]:rounded-tr-media'
		);
	}

	if ($layout === 'constrained') {
		// Si le layout est de type "constrained", applique des marges/paddings globaux via un décorateur.
		$columnComponent->addDecorator(new HasGlobalPaddingDecorator());
	}

	if ($columnComponent->hasClass('is-style-card')) {
		// Si le style "card" est appliqué, utilise un décorateur pour gérer ce style.
		$columnComponent->addDecorator(new IsStyleCardDecorator());
	}

	if ($columnComponent->hasClass('is-style-first-child')) {
		// Si le style "premier enfant" est appliqué, utilise un décorateur pour le gérer.
		$columnComponent->addDecorator(new IsStyleFirstChildDecorator());
	}

	if ($columnComponent->hasClass('is-style-embed-slide')) {
		// Si le style "embed-slide" est appliqué, ajuste les classes et utilise un décorateur spécifique.
		$columnComponent->removeClass('basis-0');
		$columnComponent->addDecorator(new IsStyleEmbedSlideDecorator());
	}

	$layout = $block['attrs']['width'] ?? ''; // Récupère la largeur spécifiée du bloc.
	if (!empty($layout) && str_contains($layout, '%')) {
		// Si la largeur est exprimée en pourcentage, ajuste le `flex-basis` avec un décorateur.
		$columnComponent->removeClass('basis-0');

		$flex = str_replace('%', '', $layout);
		$columnComponent->addDecorator(new FlexBasisDecorator($flex));
	}

	// Gestion des largeurs de bordures si elles sont définies dans les styles du bloc.
	if (!empty($block['attrs']['style']['border']['width'])) {
		$columnComponent->addDecorator(
			new BorderWidthDecorator($block['attrs']['style']['border']['width'])
		);
	}

	// Gestion des bordures spécifiques (haut, bas, gauche, droite) si elles sont définies.
	if (!empty($block['attrs']['style']['border']['top']['width'])) {
		$columnComponent->addDecorator(
			new BorderTopWidthDecorator(
				$block['attrs']['style']['border']['top']['width']
			)
		);
	}

	if (!empty($block['attrs']['style']['border']['bottom']['width'])) {
		$columnComponent->addDecorator(
			new BorderBottomWidthDecorator(
				$block['attrs']['style']['border']['bottom']['width']
			)
		);
	}

	if (!empty($block['attrs']['style']['border']['left']['width'])) {
		$columnComponent->addDecorator(
			new BorderLeftWidthDecorator(
				$block['attrs']['style']['border']['left']['width']
			)
		);
	}

	if (!empty($block['attrs']['style']['border']['right']['width'])) {
		$columnComponent->addDecorator(
			new BorderRightWidthDecorator(
				$block['attrs']['style']['border']['right']['width']
			)
		);
	}

	// Gestion des couleurs de bordures si elles sont définies dans les styles du bloc.
	if (!empty($block['attrs']['style']['border']['top']['color'])) {
		$columnComponent->addDecorator(
			new BorderTopColorDecorator(
				$block['attrs']['style']['border']['top']['color']
			)
		);
	}

	if (!empty($block['attrs']['style']['border']['right']['color'])) {
		$columnComponent->addDecorator(
			new BorderRightColorDecorator(
				$block['attrs']['style']['border']['right']['color']
			)
		);
	}

	if (!empty($block['attrs']['style']['border']['left']['color'])) {
		$columnComponent->addDecorator(
			new BorderLeftColorDecorator(
				$block['attrs']['style']['border']['left']['color']
			)
		);
	}

	if (!empty($block['attrs']['style']['border']['bottom']['color'])) {
		$columnComponent->addDecorator(
			new BorderBottomColorDecorator(
				$block['attrs']['style']['border']['bottom']['color']
			)
		);
	}

	// Ajoute un décorateur pour surcharger les styles de Gutenberg.
	$columnComponent->addDecorator(new OverrideGutenbergDecorator($block));

	// Ajout du contenu interne (HTML) au composant de colonne.
	$content = $innerHtml->getInnerHtml($blockContent, 'div');
	if (!empty($content)) {
		$columnComponent->addChild($content);
	}

	// Retourne le HTML final généré pour le bloc colonne.
	return $columnComponent->getMarkup();
}
