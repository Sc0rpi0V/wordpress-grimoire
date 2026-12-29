<?php

// Inclusion des classes nécessaires
use Sc0rpi0V\Components\ButtonComponent;
use Sc0rpi0V\Components\ListComponent;
use Sc0rpi0V\Components\TokenComponent;
use Sc0rpi0V\Components\IconComponent;
use Sc0rpi0V\Decorators\NavigationLinkColorDecorator;
use Sc0rpi0V\Decorators\NavigationOverlayColorDecorator;
use Sc0rpi0V\Decorators\TextFontSizeDecorator;
use Sc0rpi0V\Decorators\IconDecorator;

// Hook pour personnaliser le rendu du bloc navigation
add_action('render_block_core/navigation', 'domain_navigation_render', 10, 3);

/**
 * Vérifie si le menu contient des sous-menus.
 */
function domain_check_has_submenus(array $innerBlocks): bool
{
	foreach ($innerBlocks as $innerBlock) {
		if ($innerBlock['blockName'] === 'core/navigation-submenu') {
			return true;
		}
	}
	return false;
}

/**
 * Vérifie si le menu a l'option "ouvrir les sous-menus au clic".
 */
function domain_has_open_submenu_onclick($block, $innerBlocks)
{
	$hasSubmenus = domain_check_has_submenus($innerBlocks);
	if (!$hasSubmenus) {
		return false;
	}
	return $block['attrs']['openSubmenusOnClick'] ?? false;
}

/**
 * Personnalisation du rendu du bloc navigation.
 */
function domain_navigation_render(
	string $blockContent,
	array $block,
	WP_Block $instance
): string {
	if (
		!array_key_exists('ref', $block['attrs']) || 
		empty($block['attrs']['ref'])
	) {
		return '';
	}

	$navigationPost = get_post($block['attrs']['ref']);
	if (!isset($navigationPost) || $navigationPost->post_status !== 'publish') {
		return '';
	}

	$parsedBlocks = parse_blocks($navigationPost->post_content);
	$parsedBlocks = block_core_navigation_filter_out_empty_blocks($parsedBlocks);
	$innerBlocks = new WP_Block_List($parsedBlocks, $block['attrs']);

	// Initialisation du composant principal de navigation
	$navigationComponent = new TokenComponent();
	$navigationComponent->setTagName('nav');

	$navigationList = new ListComponent();
	$navigationList->addClass('wp-block-navigation-list flex flex-col');

	$overlayMenu = $block['attrs']['overlayMenu'] ?? 'mobile';

	// Gestion du menu overlay pour mobile
	if ($overlayMenu === 'mobile') {
		$navigationComponent->addAttribute(
			'x-data',
			'{ isNavigationOpen: window.innerWidth >= 768 }'
		);

		// Bouton pour ouvrir/fermer le menu
		$navigationTriggerButton = new ButtonComponent();
		$navigationTriggerButton->addClass('md:hidden');
		$navigationTriggerButton->addAttribute('x-on:click', 'isNavigationOpen = !isNavigationOpen');
		$navigationTriggerButton->addAttribute('x-bind:aria-expanded', 'isNavigationOpen');

		// Icône burger pour ouvrir
		$iconBurgerMenu = new IconComponent('burger_menu');
		$iconBurgerMenu->addAttribute('x-show', '!isNavigationOpen');
		$iconBurgerMenu->addAttribute('aria-label', 'Ouvrir le menu');
		$iconBurgerMenu->addAttribute('aria-hidden', 'isNavigationOpen');
		$navigationTriggerButton->addChild($iconBurgerMenu->getMarkup());

		// Icône pour fermer
		$iconClose = new IconComponent('close');
		$iconClose->addAttribute('x-show', 'isNavigationOpen');
		$iconClose->addAttribute('aria-label', 'Fermer le menu');
		$iconClose->addAttribute('aria-hidden', '!isNavigationOpen');
		$navigationTriggerButton->addChild($iconClose->getMarkup());

		$navigationTriggerButton->addDecorator(new IconDecorator());
		$navigationComponent->addChild($navigationTriggerButton->getMarkup());

		// Configuration des attributs du menu
		$navigationList->addAttribute('x-bind:aria-expanded', 'isNavigationOpen');
		$navigationList->addAttribute(
			'x-init',
			'
			new ResizeObserver(entries => {
				for (let entry of entries) {
					isNavigationOpen = entry.contentRect.width >= 768;
				}
			}).observe($el);
		'
		);

		// Classes pour le comportement adaptatif
		$navigationList->addClass('md:flex md:flex-row md:items-center');
		$navigationList->addClass(
			'fixed top-[80px] left-0 w-screen h-screen z-[110] -translate-x-full pointer-events-none transition-transform duration-300'
		);
		$navigationList->addClass(
			'aria-expanded:translate-x-0 aria-expanded:pointer-events-auto'
		);
	}

	// Ajout des décorateurs de couleur et de taille
	if (!empty($block['attrs']['textColor'])) {
		$navigationList->addDecorator(new NavigationLinkColorDecorator($block['attrs']['textColor']));
	}

	if (!empty($block['attrs']['overlayTextColor'])) {
		$navigationList->addDecorator(new NavigationOverlayColorDecorator($block['attrs']['overlayTextColor']));
	}

	if (!empty($block['attrs']['fontSize'])) {
		$navigationList->addDecorator(new TextFontSizeDecorator($block['attrs']['fontSize']));
	}

	// Gestion des sous-menus
	$hasOpenSubmenuOnClick = domain_has_open_submenu_onclick($block, $parsedBlocks);

	foreach ($innerBlocks as $innerBlock) {
		$navigationList->addChild($innerBlock->render());
	}

	$navigationComponent->addChild($navigationList->getMarkup());

	return $navigationComponent->getMarkup();
}
