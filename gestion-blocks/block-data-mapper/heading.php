<?php

// Importation des composants et des décorateurs nécessaires pour personnaliser le rendu du bloc "Heading".
use Sc0rpi0V\Components\HeadingComponent;
use Sc0rpi0V\Decorators\HeadingThemeDecorator;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\TextFontSizeDecorator;
use Sc0rpi0V\Decorators\AlignDecorator;
use Sc0rpi0V\Decorators\HeadingSpacingDecorator;
use Sc0rpi0V\Decorators\LinkColorDecorator;
use Sc0rpi0V\Decorators\LinkColorHoverDecorator;
use Sc0rpi0V\Decorators\MarkThemeDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;
use Sc0rpi0V\Decorators\BorderRadiusTopRightDecorator;
use Sc0rpi0V\Decorators\BorderRadiusTopLeftDecorator;
use Sc0rpi0V\Decorators\BorderRadiusBottomLeftDecorator;
use Sc0rpi0V\Decorators\BorderRadiusBottomRightDecorator;

// Hook pour personnaliser le rendu des blocs "Heading" de Gutenberg.
add_action('render_block_core/heading', 'domain_heading_render', 10, 3);

/**
 * Fonction de rendu personnalisé pour le bloc Heading.
 *
 * @param string $blockContent Contenu HTML généré par Gutenberg.
 * @param array  $block        Attributs et données du bloc.
 * @return string HTML modifié du bloc.
 */
function domain_heading_render(string $blockContent, array $block): string
{
	// Création d'une instance du composant Heading.
	$heading = new HeadingComponent();

	$id = null; // ID du bloc si disponible.
	$innerHtml = new InnerHtml();

	// Définition du niveau du titre (h1, h2, etc.) avec une valeur par défaut de 2.
	$level = $block['attrs']['level'] ?? 2;
	$heading->setLevel($level);

	// Extraction de l'élément HTML du titre et de son contenu interne.
	$groupElement = $innerHtml->getElement($blockContent, 'h' . $level);
	$innerContent = $innerHtml->getInnerHtml($blockContent);

	// Si l'élément possède un ID, on le récupère.
	if ($groupElement instanceof DomElement) {
		$id = $groupElement->getAttribute('id');
	}

	// Ajout du contenu interne au composant Heading.
	if (!empty($innerContent)) {
		$heading->addChild($innerContent);
	}

	// Ajout d'un décorateur pour gérer les thèmes appliqués au titre.
	$headingThemeDecorator = new HeadingThemeDecorator();
	$heading->addDecorator($headingThemeDecorator);

	// Ajout d'un espace autour du titre si le bloc n'est pas dans une ligne de mise en page.
	if (!domain_has_parent_layout_row($block)) {
		$heading->addDecorator(new HeadingSpacingDecorator());
	}

	// Ajout d'une classe CSS pour souligner les liens dans le titre.
	$heading->addClass('[&_a]:underline');

	// Redéfinition du niveau du titre si spécifié dans les attributs.
	if (!empty($block['attrs']['level'])) {
		$heading->setLevel($block['attrs']['level']);
	}

	// Gestion de la taille de la police selon l'attribut "fontSize".
	$fontSize = $block['attrs']['fontSize'] ?? 'h' . $heading->getLevel();
	$heading->addDecorator(new TextFontSizeDecorator($fontSize));

	// Ajout d'une classe CSS spécifique si la taille est "light-title".
	if (
		!empty($block['attrs']['fontSize']) &&
		$block['attrs']['fontSize'] === 'light-title'
	) {
		$heading->addClass('[&_+_*]:!mt-2xs');
	}

	// Ajout de l'ID récupéré à l'attribut du composant si disponible.
	if (!empty($id)) {
		$heading->addAttribute('id', $id);
	}

	// Gestion de l'alignement selon les attributs du bloc.
	if (
		!domain_has_parent_layout($block) ||
		domain_has_parent_layout_constrained($block)
	) {
		$align = $block['attrs']['align'] ?? 'default';
		$heading->addDecorator(new AlignDecorator($align));
	}

	// Application de la couleur des liens si définie dans les styles du bloc.
	if (!empty($block['attrs']['style']['elements']['link']['color']['text'])) {
		$heading->addDecorator(
			new LinkColorDecorator(
				$block['attrs']['style']['elements']['link']['color']['text']
			)
		);
	}

	// Gestion de la couleur des liens au survol si spécifiée.
	if (
		!empty(
			$block['attrs']['style']['elements']['link'][':hover']['color']['text']
		)
	) {
		$heading->addDecorator(
			new LinkColorHoverDecorator(
				$block['attrs']['style']['elements']['link'][':hover']['color']['text']
			)
		);
	}

	// Gestion des couleurs de fond et des bordures arrondies si un background est défini.
	$backgroundColor = $block['attrs']['backgroundColor'] ?? '';
	if (!empty($backgroundColor)) {
		// Ajout de padding autour du titre.
		$heading->addClass('px-m py-m');

		// Détermination des rayons de bordure globaux et spécifiques.
		$borderRadiusGlobal = is_string(
			$block['attrs']['style']['border']['radius'] ?? null
		)
			? $block['attrs']['style']['border']['radius']
			: 'large';

		// Application des rayons de bordure pour chaque coin.
		$borderRadiusTopRight =
			$block['attrs']['style']['border']['radius']['topRight'] ??
			$borderRadiusGlobal;
		$heading->addDecorator(
			new BorderRadiusTopRightDecorator($borderRadiusTopRight)
		);

		$borderRadiusTopLeft =
			$block['attrs']['style']['border']['radius']['topLeft'] ??
			$borderRadiusGlobal;
		$heading->addDecorator(
			new BorderRadiusTopLeftDecorator($borderRadiusTopLeft)
		);

		$borderRadiusBottomLeft =
			$block['attrs']['style']['border']['radius']['bottomLeft'] ??
			$borderRadiusGlobal;
		$heading->addDecorator(
			new BorderRadiusBottomLeftDecorator($borderRadiusBottomLeft)
		);

		$borderRadiusBottomRight =
			$block['attrs']['style']['border']['radius']['bottomRight'] ??
			$borderRadiusGlobal;
		$heading->addDecorator(
			new BorderRadiusBottomRightDecorator($borderRadiusBottomRight)
		);
	}

	// Ajout de classes CSS personnalisées définies dans les attributs.
	if (!empty($block['attrs']['className'])) {
		$heading->addClass($block['attrs']['className']);
	}

	// Application d'un décorateur pour surcharger les styles par défaut de Gutenberg.
	$heading->addDecorator(new OverrideGutenbergDecorator($block));

	// Extraction du balisage généré par le composant.
	$mark = $heading->getMarkup();
	$html = new WP_HTML_Tag_Processor($mark);

	// Gestion spécifique pour les éléments "mark" avec une couleur de fond.
	if (
		$html->next_tag(['tag_name' => 'mark']) &&
		$html->has_class('has-background-color')
	) {
		$decorator = new MarkThemeDecorator();
		$existingClasses = $html->get_attribute('class');

		// Ajout de la classe CSS du décorateur.
		$classNames = explode(' ', $existingClasses);
		$classNames[] = $decorator->getClassName();

		$html->set_attribute('class', join(' ', $classNames));
	}

	// Retourne le HTML mis à jour pour le bloc.
	return $html->get_updated_html();
}
