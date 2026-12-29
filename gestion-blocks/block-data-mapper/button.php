<?php

use Sc0rpi0V\Components\ButtonComponent; // Importation de la classe pour gérer un composant bouton personnalisé.
use Sc0rpi0V\Components\InnerHtml; // Classe pour manipuler le contenu HTML.
use Sc0rpi0V\Components\LinkComponent; // Classe pour gérer un bouton sous forme de lien.
use Sc0rpi0V\Components\Tabs\TabTriggerAlpineInteractor; // Classe pour gérer les interactions Alpine.js pour un bouton de type onglet.
use Sc0rpi0V\Decorators\IsStyleOutlineDecorator; // Décorateur pour gérer le style outline d'un bouton.
use Sc0rpi0V\Decorators\ButtonWidthDecorator; // Décorateur pour gérer la largeur d'un bouton.
use Sc0rpi0V\Decorators\IsStyleLinkDecorator; // Décorateur pour appliquer un style de lien au bouton.
use Sc0rpi0V\Decorators\ButtonBehaviourDecorator; // Décorateur pour les comportements généraux du bouton.
use Sc0rpi0V\Decorators\ButtonThemeDecorator; // Décorateur pour gérer les thèmes d'un bouton.
use Sc0rpi0V\Decorators\IsStyleFillDecorator; // Décorateur pour appliquer un style rempli au bouton.

add_action('render_block_core/button', 'domain_button_render', 10, 3);
// Cette fonction personnalise le rendu du bloc bouton dans Gutenberg.

function domain_button_render(string $blockContent, array $block): string
{
    // Initialisation du composant bouton.
    $buttonComponent = new ButtonComponent();

    // Instanciation d'un outil pour manipuler le contenu HTML.
    $innerHtml = new InnerHtml();
    $blockContent = $innerHtml->getInnerHtml($blockContent); // Extrait le contenu HTML interne du bloc.
    
    // Récupère un élément <img> à l'intérieur du contenu.
    $imageElement = $innerHtml->getElement($blockContent, 'img');

    // Récupère soit un élément <a>, soit un <button>.
    $buttonElement =
        $innerHtml->getElement($blockContent, 'a') ??
        $innerHtml->getElement($blockContent, 'button');

    // Si aucun élément bouton n'existe, on retourne une chaîne vide.
    if (empty($buttonElement)) {
        return '';
    }

    // Si le bouton est un lien (<a>), utilise un composant de type lien.
    if (!empty($buttonElement->getAttribute('href'))) {
        $buttonComponent = new LinkComponent();
        
        // Récupère les attributs du lien.
        $href = $buttonElement->getAttribute('href');
        $target = $buttonElement->getAttribute('target');
        $rel = $buttonElement->getAttribute('rel');

        if (!empty($href)) {
            $buttonComponent->setHref($href); // Définit l'URL du lien.
        }

        if (!empty($target)) {
            $buttonComponent->setTarget($target); // Définit l'attribut `target`.
        }

        if (!empty($rel)) {
            $buttonComponent->setRel($rel); // Définit l'attribut `rel`.
        }
    }

    // Ajoute des classes CSS personnalisées définies dans les attributs du bloc.
    if (!empty($block['attrs']['className'])) {
        $buttonComponent->addClass($block['attrs']['className']);
    }

    // Ajoute le texte du bouton.
    $label = $buttonElement->textContent;
    if (!empty($label)) {
        $buttonComponent->addChild($label);
    }

    // Si c'est un élément <button>, configure l'attribut `type`.
    if ($buttonElement->tagName === 'button') {
        $type = $buttonElement->getAttribute('type') ?: 'button';
        $buttonComponent->setType($type);
    }

    // Ajoute les décorateurs par défaut pour le comportement et le thème.
    $buttonComponent->addDecorator(new ButtonBehaviourDecorator());
    $buttonComponent->addDecorator(new ButtonThemeDecorator());

    // Si le style du bouton n'est ni "outline" ni "link", applique un style rempli.
    if (
        !$buttonComponent->hasClass('is-style-outline') &&
        !$buttonComponent->hasClass('is-style-link')
    ) {
        $buttonColor = $block['attrs']['backgroundColor'] ?? 'tonic';
        $buttonComponent->addDecorator(new IsStyleFillDecorator($buttonColor));
    }

    // Gère la largeur personnalisée du bouton si elle est définie.
    if (!empty($block['attrs']['width'])) {
        $buttonComponent->addDecorator(
            new ButtonWidthDecorator($block['attrs']['width'])
        );
        $buttonComponent->addClass('justify-center');
    }

    // Ajoute toutes les classes CSS définies sur l'élément bouton.
    $classes = $buttonElement->getAttribute('class');
    if (!empty($classes)) {
        $buttonComponent->addClass($classes);
    }

    // Si le bouton a un style "outline", applique le décorateur correspondant.
    if ($buttonComponent->hasClass('is-style-outline')) {
        $buttonColor = $block['attrs']['textColor'] ?? 'tonic';
        $buttonComponent->addDecorator(new IsStyleOutlineDecorator($buttonColor));
    }

    // Si le bouton a un style "link", applique un décorateur de lien et gère les images.
    if ($buttonComponent->hasClass('is-style-link')) {
        $buttonColor = $block['attrs']['textColor'] ?? 'tonic';

        // Ajoute l'image au contenu du bouton si elle est présente.
        if (!empty($imageElement)) {
            $imageHTML = $innerHtml->getHtmlFromElement($imageElement);
            $buttonComponent->addChild($imageHTML);
        }

        $buttonComponent->addDecorator(new IsStyleLinkDecorator($buttonColor));
    }

    // Si le bouton agit comme un déclencheur d'onglet (tab trigger).
    if (
        !empty($block['attrs']['isTabTrigger']) &&
        array_key_exists('tabId', $block['attrs']) &&
        !empty($block['attrs']['tabId'])
    ) {
        // Applique les interactions Alpine.js.
        $alpineInteractor = new TabTriggerAlpineInteractor($buttonComponent);
        $alpineInteractor->applyInteractions($block['attrs']);
    }

    // Retourne le code HTML final du bouton.
    return $buttonComponent->getMarkup();
}
