<?php

// Inclusion des classes nécessaires
use Sc0rpi0V\Components\PostTermsComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;
use Sc0rpi0V\Decorators\BorderRadiusDecorator;
use Sc0rpi0V\Decorators\TextFontSizeDecorator;
use Sc0rpi0V\Decorators\BackgroundColorDecorator;
use Sc0rpi0V\Decorators\PostTermsDecorator;
use Sc0rpi0V\Decorators\PaddingTopDecorator;
use Sc0rpi0V\Decorators\PaddingBottomDecorator;
use Sc0rpi0V\Decorators\PaddingLeftDecorator;
use Sc0rpi0V\Decorators\PaddingRightDecorator;
use Sc0rpi0V\Components\LinkComponent;

// Hook pour personnaliser le rendu du bloc post-terms
add_action('render_block_core/post-terms', 'domain_post_terms_render', 10, 3);

/**
 * Personnalisation du rendu du bloc post-terms.
 *
 * @param string $blockContent Le contenu HTML brut du bloc.
 * @param array  $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_post_terms_render(string $blockContent, array $block): string {
	// Initialisation du composant principal pour les termes du post
	$postTermsComponent = new PostTermsComponent();
	// Initialisation de la récupération du contenu HTML interne
	$innerHtml = new InnerHtml();

	// Extraction du contenu HTML complet du bloc
	$innerHtmlContent = $innerHtml->getInnerHtml($blockContent);

	// Extraction du contenu HTML des liens (balises <a>) à l'intérieur du bloc
	$postTermsInnerHtml = $innerHtml->getInnerHtmlFromTagName($blockContent, 'a');

	// Récupération de tous les éléments <a> du bloc
	$innerHtmlGetElements = $innerHtml->getElements($innerHtmlContent, 'a');

	// Traitement des éléments <a> trouvés dans le bloc
	foreach ($innerHtmlGetElements as $element) {
		if ($element->tagName !== 'a') {
			continue; // Si ce n'est pas un lien <a>, on passe à l'élément suivant
		}

		// Création d'un nouveau composant LinkComponent pour chaque lien
		$link = new LinkComponent();

		// Récupération des attributs href et rel du lien
		$href = $element->getAttribute('href');
		$rel = $element->getAttribute('rel');

		// Si l'attribut href existe, on le définit pour le composant Link
		if (!empty($href)) {
			$link->setHref($href);
		}

		// Si l'attribut rel existe, on le définit pour le composant Link
		if (!empty($rel)) {
			$link->setRel($rel);
		}

		// Ajout du texte du lien comme enfant du composant Link
		$link->addChild($element->textContent);

		// Application des décorateurs pour personnaliser le style du lien
		$link->addDecorator(new BorderRadiusDecorator('xsmall'));  // Bordure arrondie
		$link->addDecorator(new PaddingTopDecorator('var:preset|spacing|2xs'));  // Espacement en haut
		$link->addDecorator(new PaddingBottomDecorator('var:preset|spacing|2xs'));  // Espacement en bas
		$link->addDecorator(new PaddingLeftDecorator('var:preset|spacing|2xs'));  // Espacement à gauche
		$link->addDecorator(new PaddingRightDecorator('var:preset|spacing|2xs'));  // Espacement à droite
		$link->addDecorator(new TextFontSizeDecorator('caption'));  // Taille de la police
		$link->addDecorator(new BackgroundColorDecorator('deep-10'));  // Couleur de fond
		$link->addClass('z-10');  // Classe CSS supplémentaire

		// Ajout du lien personnalisé au composant principal
		$postTermsComponent->addChild($link->getMarkup());
	}

	// Application des décorateurs supplémentaires pour le composant des termes du post
	$postTermsComponent->addDecorator(new PostTermsDecorator());
	// Surcharge des styles par défaut de Gutenberg
	$postTermsComponent->addDecorator(new OverrideGutenbergDecorator($block));

	// Retour du HTML final du composant personnalisé
	return $postTermsComponent->getMarkup();
}
