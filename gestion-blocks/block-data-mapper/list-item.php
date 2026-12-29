<?php

// Inclusion des classes nécessaires pour personnaliser le bloc list-item
use Sc0rpi0V\Components\ListItemComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;

// Ajoute un hook pour personnaliser le rendu du bloc "list-item" de Gutenberg
add_action('render_block_core/list-item', 'domain_list_item_render', 10, 3);

/**
 * Fonction pour personnaliser le rendu du bloc list-item.
 *
 * @param string $blockContent Contenu HTML généré par défaut pour le bloc.
 * @param array  $block        Données du bloc, y compris ses attributs.
 * @return string              Contenu HTML personnalisé.
 */
function domain_list_item_render(string $blockContent, array $block): string
{
    // Initialisation du composant ListItem
    $listItemComponent = new ListItemComponent();

    // Utilisation de InnerHtml pour extraire le contenu interne du bloc
    $innerHtml = new InnerHtml();
    $content = $innerHtml->getInnerHtml($blockContent); // Extrait uniquement le contenu interne sans les balises conteneurs

    // Ajoute une classe CSS spécifique pour styliser les liens dans le list-item
    $listItemComponent->addClass('[&_a]:underline'); // Applique un style de soulignement aux liens dans le contexte du list-item

    // Ajout d'un décorateur pour remplacer le comportement par défaut de Gutenberg
    $listItemComponent->addDecorator(new OverrideGutenbergDecorator($block));

    // Si le contenu extrait n'est pas vide, on l'ajoute comme enfant du composant
    if (!empty($content)) {
        $listItemComponent->addChild($content);
    }

    // Retourne le HTML final généré par le composant list-item
    return $listItemComponent->getMarkup();
}
