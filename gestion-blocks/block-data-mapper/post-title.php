<?php

// Inclusion des classes nécessaires
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Components\HeadingComponent;
use Sc0rpi0V\Decorators\TextFontSizeDecorator;
use Sc0rpi0V\Decorators\AlignDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;

// Hook pour personnaliser le rendu du bloc post-title
add_action('render_block_core/post-title', 'domain_post_title_render', 10, 3);

/**
 * Personnalisation du rendu du bloc post-title.
 *
 * @param string $blockContent Le contenu HTML brut du bloc.
 * @param array  $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_post_title_render(string $blockContent, array $block): string {
	// Création d'une instance du composant HeadingComponent
	$component = new HeadingComponent();
	// Initialisation de la récupération du contenu HTML interne
	$innerHtml = new InnerHtml();
	$htmlContent = $innerHtml->getInnerHtml($blockContent);

	// Vérification du niveau (level) du titre et application de la taille de police
	if (!empty($block['attrs']['level'])) {
		$component->setLevel($block['attrs']['level']);  // Définir le niveau (h1, h2, h3, etc.)
		$component->addDecorator(
			new TextFontSizeDecorator('h' . $block['attrs']['level'])  // Appliquer la taille de police selon le niveau
		);
	}

	// Ajout de la classe CSS wp-block-post-title
	$component->addClass('wp-block-post-title');

	// Si nous sommes sur une page singulière (post ou page unique), ajouter un alignement par défaut
	if (is_singular()) {
		$component->addDecorator(new AlignDecorator('default'));  // Définir l'alignement par défaut
	}

	// Appliquer un décorateur pour surcharger les styles de Gutenberg
	$component->addDecorator(new OverrideGutenbergDecorator($block));

	// Ajout du contenu HTML du titre au composant
	$component->addChild($htmlContent);

	// Retourner le rendu final du composant
	return $component->getMarkup();
}
