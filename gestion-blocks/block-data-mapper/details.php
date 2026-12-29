<?php

use Sc0rpi0V\Components\AccordionCompoundComponent; // Composant pour gérer l'accordéon.
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator; // Décorateur pour remplacer les styles de Gutenberg par des styles personnalisés.
use Sc0rpi0V\Components\InnerHtml; // Composant pour extraire et gérer le HTML interne du bloc.
use Sc0rpi0V\Decorators\AlignDecorator; // Décorateur pour appliquer l'alignement du bloc.
use Sc0rpi0V\Decorators\BlockGapDecorator; // Décorateur pour gérer l'espacement entre les blocs.
use Sc0rpi0V\Decorators\DetailsThemeDecorator; // Décorateur pour appliquer un thème au bloc "details".
use Sc0rpi0V\Decorators\SummaryThemeDecorator; // Décorateur pour appliquer un thème au résumé de l'accordéon.
use Sc0rpi0V\Decorators\DetailsSpacingDecorator; // Décorateur pour gérer l'espacement à l'intérieur du bloc "details".
use Sc0rpi0V\Decorators\IsStyleLinkDecorator; // Décorateur pour appliquer un style de lien au résumé.
use Sc0rpi0V\Decorators\ShadowDecorator; // Décorateur pour ajouter une ombre autour du bloc.
use Sc0rpi0V\Decorators\SummaryIconDecorator; // Décorateur pour ajouter une icône au résumé.
use Sc0rpi0V\Decorators\DetailsEmbedDecorator; // Décorateur pour gérer l'intégration spécifique des détails.
use Sc0rpi0V\Decorators\ButtonBehaviourDecorator; // Décorateur pour appliquer un comportement spécifique aux boutons dans le résumé.
use Sc0rpi0V\Decorators\DetailsBehaviourDecorator; // Décorateur pour gérer le comportement global du bloc "details".
use Sc0rpi0V\Decorators\SummaryBehaviourDecorator; // Décorateur pour gérer le comportement du résumé de l'accordéon.
use Sc0rpi0V\Decorators\DetailsContentDecorator; // Décorateur pour appliquer un style au contenu du bloc "details".

add_action('render_block_core/details', 'detailsBlockDataMapper', 10, 3);
// Action personnalisée pour rendre le bloc "details" avec les décorateurs et les composants spécifiés.

function detailsBlockDataMapper(
	string $blockContent, // Le contenu du bloc "details" (HTML).
	array $block, // Attributs du bloc dans Gutenberg.
	WP_Block $instance // Instance du bloc.
): string {
	// Crée une instance du composant d'accordéon.
	$detailsComponent = new AccordionCompoundComponent();

	// Crée une instance du composant InnerHtml pour extraire et manipuler le contenu HTML.
	$innerHtml = new InnerHtml();

	// Extrait le contenu HTML interne du bloc.
	$blockContent = $innerHtml->getInnerHtml($blockContent);
	// Extrait l'élément "summary" du contenu (le résumé de l'accordéon).
	$summaryContent = $innerHtml->getElement($blockContent, 'summary');

	// Extrait le contenu HTML du résumé et l'élément complet (pour le remplacement).
	$summaryHTMLContent = $innerHtml->getInnerHtmlFromElement($summaryContent);
	$summaryElement = $innerHtml->getHtmlFromElement($summaryContent);

	// Retire le résumé du contenu principal pour ne garder que la partie du détail.
	$contentWithoutSummary = str_replace($summaryElement, '', $blockContent);

	// Si l'élément "summary" est vide ou n'est pas un élément DOM valide, retourne le contenu original du bloc.
	if (empty($summaryContent) || !($summaryContent instanceof \DOMElement)) {
		return $blockContent;
	}

	// Récupère l'alignement du bloc (par défaut, "default").
	$align = $block['attrs']['align'] ?? 'default';

	// Applique l'alignement uniquement si le bloc ne fait pas partie d'une disposition contrainte.
	if (
		!domain_has_parent_layout($block) ||
		domain_has_parent_layout_constrained($block)
	) {
		$detailsComponent->addDecorator(new AlignDecorator($align));
	}

	// Si l'attribut "showContent" est défini, applique-le au composant d'accordéon.
	if (!empty($block['attrs']['showContent'])) {
		$detailsComponent->setShowContent($block['attrs']['showContent']);
	}

	// Applique un décorateur pour gérer le comportement global du bloc "details".
	$detailsComponent->addDecorator(new DetailsBehaviourDecorator());

	// Applique un décorateur au résumé pour gérer son comportement.
	$detailsComponent
		->getSummaryComponent()
		->addDecorator(new SummaryBehaviourDecorator());

	// Si une classe CSS personnalisée est définie pour le bloc, l'ajoute au composant.
	if (!empty($block['attrs']['className'])) {
		$detailsComponent->addClass($block['attrs']['className']);
	}

	// Si le bloc n'a pas le style "is-style-details-embed", applique les décorateurs suivants.
	if (!$detailsComponent->hasClass('is-style-details-embed')) {
		// Décorateur pour gérer l'espacement interne du bloc "details".
		$detailsComponent->addDecorator(new DetailsSpacingDecorator());

		// Applique un thème au résumé (pour modifier l'apparence du résumé).
		$detailsComponent
			->getSummaryComponent()
			->addDecorator(new SummaryThemeDecorator());

		// Applique un décorateur pour ajouter une icône au résumé.
		$detailsComponent
			->getSummaryComponent()
			->addDecorator(new SummaryIconDecorator());

		// Applique un décorateur pour modifier le contenu interne du bloc "details".
		$detailsComponent
			->getContentComponent()
			->addDecorator(new DetailsContentDecorator());
	}

	// Si le style "is-style-details-embed" est activé, applique des décorateurs spécifiques pour l'intégration.
	if ($detailsComponent->hasClass('is-style-details-embed')) {
		// Applique un style de lien au résumé du bloc "details".
		$detailsComponent
			->getSummaryComponent()
			->addDecorator(new IsStyleLinkDecorator('tonic'));

		// Applique un comportement de bouton au résumé.
		$detailsComponent
			->getSummaryComponent()
			->addDecorator(new ButtonBehaviourDecorator());

		// Ajoute un espacement spécifique entre les blocs.
		$detailsComponent
			->getSummaryComponent()
			->addDecorator(new BlockGapDecorator('var:preset|spacing|2xs'));

		// Applique une classe CSS pour modifier la taille des icônes SVG dans le résumé.
		$detailsComponent
			->getSummaryComponent()
			->addClass('[&_svg]:w-4 [&_svg]:h-4');
	}

	// Applique un décorateur pour remplacer les styles par défaut de Gutenberg par des styles personnalisés.
	$detailsComponent->addDecorator(new OverrideGutenbergDecorator($block));

	// Ajoute le contenu du résumé et le contenu détaillé dans les composants correspondants.
	$detailsComponent->getSummaryComponent()->addChild($summaryHTMLContent);
	$detailsComponent->getContentComponent()->addChild($contentWithoutSummary);

	// Retourne le HTML final généré pour le bloc "details", incluant les décorateurs et le contenu.
	return $detailsComponent->getMarkup();
}
