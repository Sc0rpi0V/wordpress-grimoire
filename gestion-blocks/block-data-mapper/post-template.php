<?php

// Inclusion des classes nécessaires
use Sc0rpi0V\Components\PostTemplateComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\TypeDecorator;
use Sc0rpi0V\Decorators\GridDecorator;
use Sc0rpi0V\Decorators\BlockGapDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;

// Hook pour personnaliser le rendu du bloc post-template
add_action(
	'render_block_core/post-template',
	'domain_post_template_render',
	10,
	3
);

/**
 * Personnalisation du rendu du bloc post-template.
 *
 * @param string $blockContent Le contenu HTML brut du bloc.
 * @param array  $block        Les données du bloc, y compris les attributs.
 *
 * @return string Le HTML personnalisé pour le bloc.
 */
function domain_post_template_render(string $blockContent, array $block): string {
	// Initialisation du composant principal du modèle de post
	$postTemplateComponent = new PostTemplateComponent();
	// Initialisation de la récupération du contenu HTML interne
	$innerHtml = new InnerHtml();

	// Extraction du contenu HTML du bloc
	$htmlContent = $innerHtml->getInnerHtml($blockContent);

	// Ajout du contenu HTML comme enfant du composant
	$postTemplateComponent->addChild($htmlContent);

	// Vérification et ajout des décorateurs en fonction des attributs du bloc
	if (!empty($block['attrs']['layout']['type'])) {
		$postTemplateComponent->addDecorator(
			new TypeDecorator($block['attrs']['layout']['type'])
		);
	}

	// Si le nombre de colonnes est défini, ajout du décorateur GridDecorator
	if (!empty($block['attrs']['layout']['columnCount'])) {
		$postTemplateComponent->addDecorator(
			new GridDecorator($block['attrs']['layout']['columnCount'])
		);
	}

	// Ajout de classes CSS pour ajuster l'aspect des éléments à l'intérieur du modèle
	$postTemplateComponent->addClass('[&_li]:relative');
	$postTemplateComponent->addClass('[&_img]:aspect-[16/10]');

	// Application du décorateur pour surcharger les styles par défaut de Gutenberg
	$postTemplateComponent->addDecorator(new OverrideGutenbergDecorator($block));

	// Retour du HTML généré par le composant
	return $postTemplateComponent->getMarkup();
}
