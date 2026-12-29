<?php

use Sc0rpi0V\Components\EmbedCompoundComponent; // Composant principal pour gérer l'intégration du bloc.
use Sc0rpi0V\Decorators\AlignDecorator; // Décorateur pour appliquer l'alignement du bloc.
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator; // Décorateur pour remplacer les styles par défaut de Gutenberg par des styles personnalisés.
use Sc0rpi0V\Decorators\EmbedDecorator; // Décorateur spécifique pour le bloc d'intégration.
use Sc0rpi0V\Decorators\FigCaptionDecorator; // Décorateur pour ajouter un style à la légende du bloc.
use Sc0rpi0V\Decorators\TextFontSizeDecorator; // Décorateur pour ajuster la taille de la police du texte.
use Sc0rpi0V\Decorators\TextColorDecorator; // Décorateur pour ajuster la couleur du texte.
use Sc0rpi0V\Decorators\MarginTopDecorator; // Décorateur pour ajuster la marge supérieure.
use Sc0rpi0V\Components\InnerHtml; // Composant pour extraire et manipuler le HTML interne du bloc.

add_action('render_block_core/embed', 'domain_embed_render', 10, 3);
// Action personnalisée qui s'exécute lorsque le bloc "embed" est rendu, appelant la fonction "domain_embed_render".

function domain_embed_render(
    string $blockContent, // Le contenu brut du bloc "embed".
    array $block, // Attributs du bloc dans Gutenberg (par exemple, alignement).
    WP_Block $instance // Instance du bloc WordPress.
): string {
    // Crée une instance du composant principal pour gérer l'intégration de contenu (embed).
    $embedCompoundComponent = new EmbedCompoundComponent();

    // Crée une instance du composant InnerHtml pour manipuler le contenu HTML du bloc.
    $innerHtml = new InnerHtml();

    // Récupère tout le contenu HTML du bloc (y compris le contenu de la balise <embed>).
    $blockContent = $innerHtml->getInnerHtml($blockContent);
    
    // Extrait la légende de l'élément <figcaption> du contenu du bloc, s'il existe.
    $figCaptionElement = $innerHtml->getInnerHtmlFromTagName(
        $blockContent,
        'figcaption'
    );
    
    // Extrait le contenu de l'élément <div> (présumé être un iframe ou un autre contenu intégrant un média).
    $iframeElement = $innerHtml->getInnerHtmlFromTagName($blockContent, 'div');

    // Récupère l'alignement du bloc, avec une valeur par défaut de 'default'.
    $align = $block['attrs']['align'] ?? 'default';
    
    // Si un alignement est défini, applique le décorateur d'alignement au composant d'intégration.
    if (!empty($align)) {
        $embedCompoundComponent->addDecorator(new AlignDecorator($align));
    }

    // Applique un décorateur générique pour le bloc d'intégration.
    $embedCompoundComponent->addDecorator(new EmbedDecorator());

    // Applique des décorateurs à la légende (<figcaption>), si elle est présente.
    $embedCompoundComponent
        ->getFigCaptionComponent() // Récupère le composant de la légende.
        ->addDecorator(new TextFontSizeDecorator('caption')); // Applique une taille de police spécifique à la légende.

    $embedCompoundComponent
        ->getFigCaptionComponent()
        ->addDecorator(new TextColorDecorator('deep-300')); // Applique une couleur spécifique au texte de la légende.

    $embedCompoundComponent
        ->getFigCaptionComponent()
        ->addDecorator(new MarginTopDecorator('2xs')); // Applique une marge supérieure à la légende.

    // Si un élément <iframe> ou <div> est trouvé, l'ajoute en tant qu'enfant du composant d'intégration.
    if (!empty($iframeElement)) {
        $embedCompoundComponent->addChild($iframeElement);
    }

    // Si une légende (<figcaption>) est trouvée, l'ajoute comme enfant du composant de légende.
    if (!empty($figCaptionElement)) {
        $embedCompoundComponent
            ->getFigCaptionComponent() // Récupère le composant de légende.
            ->addChild($figCaptionElement); // Ajoute la légende en tant qu'enfant.
    }

    // Applique un décorateur pour remplacer les styles par défaut de Gutenberg.
    $embedCompoundComponent->addDecorator(new OverrideGutenbergDecorator($block));

    // Retourne le rendu final du bloc "embed" avec tous les décorateurs et composants appliqués.
    return $embedCompoundComponent->getMarkup();
}
