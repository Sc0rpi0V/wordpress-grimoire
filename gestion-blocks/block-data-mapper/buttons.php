<?php

use Sc0rpi0V\Components\ButtonsComponent; // Importation de la classe pour gérer un composant groupe de boutons.
use Sc0rpi0V\Decorators\AlignDecorator; // Décorateur pour gérer l'alignement des boutons.
use Sc0rpi0V\Decorators\ButtonsSpacingThemeDecorator; // Décorateur pour appliquer des espacements basés sur un thème.
use Sc0rpi0V\Decorators\HorizontalAlignDecorator; // Décorateur pour gérer l'alignement horizontal des boutons.
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator; // Décorateur pour surcharger les styles par défaut de Gutenberg.

add_action('render_block_core/buttons', 'domain_buttons_render', 10, 3);
// Cette fonction personnalise le rendu du bloc "buttons" (groupe de boutons) dans Gutenberg.

function domain_buttons_render(
	string $blockContent, // Contenu HTML brut du bloc.
	array $block, // Tableau des attributs du bloc.
	WP_Block $instance // Instance du bloc, qui inclut les sous-blocs.
): string {
	// Création d'un composant personnalisé pour le groupe de boutons.
	$buttonsComponent = new ButtonsComponent();

	// Vérifie si le bloc n'est pas inclus dans un parent "layout" ou s'il est contraint.
	if (
		!domain_has_parent_layout($block) || // Vérifie si le bloc n'a pas de parent "layout".
		domain_has_parent_layout_constrained($block) // Vérifie si le layout parent est contraint.
	) {
		// Récupère l'attribut `align` ou utilise "default" par défaut.
		$align = $block['attrs']['align'] ?? 'default';

		// Ajoute un décorateur pour gérer l'alignement des boutons.
		$buttonsComponent->addDecorator(new AlignDecorator($align));
	}

	// Si un alignement horizontal est spécifié dans la disposition (layout) du bloc.
	if (!empty($block['attrs']['layout']['justifyContent'])) {
		// Ajoute un décorateur pour aligner horizontalement les boutons.
		$buttonsComponent->addDecorator(
			new HorizontalAlignDecorator($block['attrs']['layout']['justifyContent'])
		);
	}

	// Si le bloc n'est pas inclus dans un parent avec un layout en ligne (row).
	if (!domain_has_parent_layout_row($block)) {
		// Ajoute un décorateur pour appliquer des espacements thématiques entre les boutons.
		$buttonsComponent->addDecorator(new ButtonsSpacingThemeDecorator());
	}

	// Parcourt les sous-blocs (inner blocks) inclus dans le bloc "buttons".
	foreach ($instance->inner_blocks as $innerBlock) {
		// Rend chaque sous-bloc et l'ajoute comme enfant du composant boutons.
		$buttonsComponent->addChild($innerBlock->render());
	}

	// Ajoute un décorateur pour surcharger les styles par défaut de Gutenberg.
	$buttonsComponent->addDecorator(new OverrideGutenbergDecorator($block));

	// Retourne le code HTML final généré par le composant groupe de boutons.
	return $buttonsComponent->getMarkup();
}
