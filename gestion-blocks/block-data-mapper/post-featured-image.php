<?php

// Inclusion des classes nécessaires
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Components\FigureComponent;
use Sc0rpi0V\Components\ImageComponent;
use Sc0rpi0V\Decorators\PostFeaturedImageDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;

// Hook pour personnaliser le rendu du bloc post-featured-image
add_action(
	'render_block_core/post-featured-image',
	'domain_post_featured_image_render',
	10,
	3
);

/**
 * Personnalisation du rendu du bloc post-featured-image.
 *
 * @param string $blockContent Le contenu HTML brut du bloc.
 * @param array  $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_post_featured_image_render(
	string $blockContent,
	array $block
): string {
	// Initialisation du composant figure
	$component = new FigureComponent();

	// Initialisation pour récupérer le contenu HTML interne
	$innerHtml = new InnerHtml();

	// Ajout d'une classe CSS pour le bloc
	$component->addClass('wp-block-post-featured-image');

	// Application d'un décorateur personnalisé pour l'image en vedette
	$component->addDecorator(new PostFeaturedImageDecorator());

	// Vérification de la présence d'une image en vedette pour le post
	if (has_post_thumbnail()) {
		// Si une image en vedette existe, on récupère le contenu HTML du bloc
		$htmlContent = $innerHtml->getInnerHtml($blockContent);
		// On ajoute le contenu HTML extrait en tant qu'enfant du composant
		$component->addChild($htmlContent);
	} else {
		// Si aucune image en vedette n'est définie, on charge une image par défaut
		$image = new ImageComponent();
		$image->setSrc(
			get_template_directory_uri() . '/ressources/images/default-post-image.jpg'
		);
		// Ajout de l'image par défaut comme enfant du composant
		$component->addChild($image->getMarkup());
	}

	// Application d'un décorateur pour surcharger les styles de Gutenberg
	$component->addDecorator(new OverrideGutenbergDecorator($block));

	// Retourne le HTML généré par le composant, qui inclut l'image en vedette ou l'image par défaut
	return $component->getMarkup();
}
