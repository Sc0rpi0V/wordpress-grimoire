<?php

// Inclusion des classes nécessaires pour personnaliser le bloc list
use Sc0rpi0V\Components\ListComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\AlignDecorator;
use Sc0rpi0V\Decorators\ListBehaviourDecorator;
use Sc0rpi0V\Decorators\ListThemeDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;

// Ajoute un hook pour personnaliser le rendu du bloc "list" de Gutenberg
add_action('render_block_core/list', 'domain_list_render', 10, 3);

/**
 * Fonction pour personnaliser le rendu du bloc list.
 *
 * @param string $blockContent Contenu HTML par défaut généré pour le bloc.
 * @param array  $block        Données du bloc, y compris ses attributs.
 * @return string              Contenu HTML personnalisé.
 */
function domain_list_render(string $blockContent, array $block): string
{
    // Initialisation du composant ListComponent
    $listComponent = new ListComponent();

    // Extraction du contenu interne du bloc via InnerHtml
    $innerHtml = new InnerHtml();
    $content = $innerHtml->getInnerHtml($blockContent); // Récupère uniquement le contenu interne

    // Ajout du contenu à la liste s'il n'est pas vide
    if (!empty($content)) {
        $listComponent->addChild($content);
    }

    // Vérifie si la liste est ordonnée et applique le style correspondant
    if (!empty($block['attrs']['ordered'])) {
        $listComponent->ordered($block['attrs']['ordered']); // Définit si la liste est ordonnée
    }

    // Ajout du décorateur pour le comportement de la liste (ordonnée ou non)
    $listComponent->addDecorator(
        new ListBehaviourDecorator($listComponent->isOrdered())
    );

    // Ajout du décorateur pour appliquer un thème à la liste
    $listComponent->addDecorator(new ListThemeDecorator());

    // Ajoute l'alignement de la liste si elle est dans un certain contexte de mise en page
    if (
        !domain_has_parent_layout($block) ||
        domain_has_parent_layout_constrained($block)
    ) {
        $align = $block['attrs']['align'] ?? 'default'; // Définit l'alignement par défaut si non spécifié
        $listComponent->addDecorator(new AlignDecorator($align));
    }

    // Définition du type de liste si un type spécifique est défini dans les attributs
    if (!empty($block['attrs']['type'])) {
        $listComponent->setType($block['attrs']['type']); // Ex : type de puces
    }

    // Définition du point de départ de la numérotation pour une liste ordonnée
    if (!empty($block['attrs']['start'])) {
        $listComponent->setStart($block['attrs']['start']); // Ex : commence à 5 pour une liste ordonnée
    }

    // Ajout du décorateur pour surcharger les styles et comportements par défaut de Gutenberg
    $listComponent->addDecorator(new OverrideGutenbergDecorator($block));

    // Retourne le HTML final généré par le composant de liste
    return $listComponent->getMarkup();
}
