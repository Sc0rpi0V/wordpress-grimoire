<?php

use Sc0rpi0V\Components\TokenComponent; // Composant pour gérer le rendu et les propriétés du bloc de colonnes.
use Sc0rpi0V\Decorators\AlignDecorator; // Décorateur pour appliquer l'alignement du bloc.
use Sc0rpi0V\Decorators\ColumnsSpacingDecorator; // Décorateur pour gérer l'espacement des colonnes.
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator; // Décorateur pour personnaliser les styles de Gutenberg.
use Sc0rpi0V\Decorators\ColumnsGapThemeDecorator; // Décorateur pour gérer l'espacement des colonnes dans le thème.

add_action('render_block_core/columns', 'domain_columns_render', 10, 3);
// Action qui personnalise le rendu du bloc "columns" dans Gutenberg.

function domain_columns_render(
	string $blockContent,
	array $block,
	WP_Block $instance
): string {
	// Crée une instance du composant de colonnes personnalisé.
	$columnsComponent = new TokenComponent();

	// Ajoute des classes CSS par défaut pour la gestion des colonnes et du comportement responsive.
	$columnsComponent->addClass('wp-block-columns');
	$columnsComponent->addClass('flex flex-col md:flex-row w-full max-w-full');

	// Vérifie si l'espacement entre les blocs (blockGap) est défini dans les attributs du bloc.
	// Si ce n'est pas le cas, applique le décorateur de thème pour l'espacement des colonnes.
	if (
		empty($block['attrs']['style']['spacing']['blockGap']) ||
		empty($block['attrs']['style']['spacing']['blockGap']['left'])
	) {
		$columnsComponent->addDecorator(
			new ColumnsGapThemeDecorator(count($instance->inner_blocks))
		);
	}

	// Applique l'alignement du bloc si le parent ne limite pas la disposition du bloc.
	if (
		!domain_has_parent_layout($block) ||
		domain_has_parent_layout_constrained($block)
	) {
		// Récupère l'alignement défini dans les attributs du bloc, ou utilise "default" comme valeur par défaut.
		$align = $block['attrs']['align'] ?? 'default';
		// Applique le décorateur d'alignement.
		$columnsComponent->addDecorator(new AlignDecorator($align));
	}

	// Récupère la couleur de fond définie dans les attributs du bloc, si elle existe.
	$backgroundColor = $block['attrs']['backgroundColor'] ?? '';
	if (!empty($backgroundColor)) {
		// Si une couleur de fond est définie, applique des classes pour gérer les marges et les coins arrondis.
		$columnsComponent->addClass('px-m py-m');
		$columnsComponent->addClass('rounded-lg');
	}

	// Vérifie si le bloc doit avoir un espacement supplémentaire entre les colonnes,
	// selon si le parent n'est pas une disposition de type "stack" ou "row".
	if (
		!domain_has_parent_layout_stack($block) ||
		!domain_has_parent_layout_row($block)
	) {
		// Applique un décorateur pour gérer l'espacement des colonnes.
		$columnsComponent->addDecorator(new ColumnsSpacingDecorator());
	}

	// Applique un décorateur pour remplacer les styles par défaut de Gutenberg avec des styles personnalisés.
	$columnsComponent->addDecorator(new OverrideGutenbergDecorator($block));

	// Si le bloc a des classes CSS supplémentaires définies dans ses attributs, les ajoute au composant.
	if (!empty($block['attrs']['className'])) {
		$columnsComponent->addClass($block['attrs']['className']);
	}

	// Ajoute chaque "inner block" (bloc interne) à la colonne.
	foreach ($instance->inner_blocks as $innerBlock) {
		// Récupère le rendu de chaque bloc interne et l'ajoute comme enfant du composant de colonnes.
		$columnsComponent->addChild($innerBlock->render());
	}

	// Retourne le HTML final généré pour le bloc de colonnes, incluant les décorateurs et le contenu.
	return $columnsComponent->getMarkup();
}
