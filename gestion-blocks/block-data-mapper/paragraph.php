<?php

// Inclusion des classes nécessaires
use Sc0rpi0V\Components\ParagraphComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\TextAlignDecorator;
use Sc0rpi0V\Decorators\AlignDecorator;
use Sc0rpi0V\Decorators\LinkColorDecorator;
use Sc0rpi0V\Decorators\LinkColorHoverDecorator;
use Sc0rpi0V\Decorators\ParagraphSpacingThemeDecorator;
use Sc0rpi0V\Decorators\MarkThemeDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;
use Sc0rpi0V\Components\IconComponent;
use Sc0rpi0V\Decorators\BorderRadiusTopRightDecorator;
use Sc0rpi0V\Decorators\BorderRadiusTopLeftDecorator;
use Sc0rpi0V\Decorators\BorderRadiusBottomLeftDecorator;
use Sc0rpi0V\Decorators\BorderRadiusBottomRightDecorator;

// Hook pour personnaliser le rendu du bloc paragraphe
add_action('render_block_core/paragraph', 'domain_paragraph_render', 10, 3);

/**
 * Personnalisation du rendu du bloc paragraphe.
 */
function domain_paragraph_render(string $blockContent, array $block): string
{
	$paragraphComponent = new ParagraphComponent();

	// Récupération du contenu interne du bloc
	$innerHtml = new InnerHtml();
	$content = $innerHtml->getInnerHtml($blockContent);

	// Ajout d'une classe CSS pour les liens dans le paragraphe
	$paragraphComponent->addClass('[&_a]:underline');

	// Ajout de marges pour les paragraphes hors des layouts spécifiques
	if (!domain_has_parent_layout_row($block)) {
		$paragraphComponent->addDecorator(new ParagraphSpacingThemeDecorator());
	}

	// Gestion de l'alignement
	if (
		!domain_has_parent_layout($block) || 
		domain_has_parent_layout_constrained($block)
	) {
		$align = $block['attrs']['align'] ?? 'default';
		$paragraphComponent->addDecorator(new AlignDecorator($align));
	}

	if (!empty($block['attrs']['align'])) {
		$paragraphComponent->addDecorator(new TextAlignDecorator($block['attrs']['align']));
	}

	// Application de la couleur des liens
	if (!empty($block['attrs']['style']['elements']['link']['color']['text'])) {
		$paragraphComponent->addDecorator(
			new LinkColorDecorator($block['attrs']['style']['elements']['link']['color']['text'])
		);
	}

	// Application de styles spécifiques pour la taille de police
	if (!empty($block['attrs']['fontSize']) && $block['attrs']['fontSize'] === 'light-title') {
		$paragraphComponent->addClass('[&_+_*]:!mt-2xs');
	}

	// Application de la couleur des liens au survol
	if (!empty($block['attrs']['style']['elements']['link'][':hover']['color']['text'])) {
		$paragraphComponent->addDecorator(
			new LinkColorHoverDecorator($block['attrs']['style']['elements']['link'][':hover']['color']['text'])
		);
	}

	// Gestion du fond et des bordures arrondies
	$backgroundColor = $block['attrs']['backgroundColor'] ?? '';
	if (!empty($backgroundColor)) {
		$paragraphComponent->addClass('px-m py-m');

		$borderRadiusGlobal = is_string($block['attrs']['style']['border']['radius'] ?? null)
			? $block['attrs']['style']['border']['radius']
			: 'large';

		$borderRadiusTopRight = $block['attrs']['style']['border']['radius']['topRight'] ?? $borderRadiusGlobal;
		$paragraphComponent->addDecorator(new BorderRadiusTopRightDecorator($borderRadiusTopRight));

		$borderRadiusTopLeft = $block['attrs']['style']['border']['radius']['topLeft'] ?? $borderRadiusGlobal;
		$paragraphComponent->addDecorator(new BorderRadiusTopLeftDecorator($borderRadiusTopLeft));

		$borderRadiusBottomLeft = $block['attrs']['style']['border']['radius']['bottomLeft'] ?? $borderRadiusGlobal;
		$paragraphComponent->addDecorator(new BorderRadiusBottomLeftDecorator($borderRadiusBottomLeft));

		$borderRadiusBottomRight = $block['attrs']['style']['border']['radius']['bottomRight'] ?? $borderRadiusGlobal;
		$paragraphComponent->addDecorator(new BorderRadiusBottomRightDecorator($borderRadiusBottomRight));
	}

	// Ajout de classes personnalisées
	if (!empty($block['attrs']['className'])) {
		$paragraphComponent->addClass($block['attrs']['className']);
	}

	// Ajout du contenu interne au composant
	if (!empty($content)) {
		$paragraphComponent->addChild($content);
	}

	// Décorateur pour surcharger les styles de Gutenberg
	$paragraphComponent->addDecorator(new OverrideGutenbergDecorator($block));

	// Gestion des balises <mark> et des décorateurs spécifiques
	$mark = $paragraphComponent->getMarkup();
	$html = new WP_HTML_Tag_Processor($mark);
	if (
		$html->next_tag(['tag_name' => 'mark']) &&
		$html->has_class('has-background-color')
	) {
		$decorator = new MarkThemeDecorator();
		$existingClasses = $html->get_attribute('class');

		$classNames = explode(' ', $existingClasses);
		$classNames[] = $decorator->getClassName();

		$html->set_attribute('class', join(' ', $classNames));
	}

	return $html->get_updated_html();
}
