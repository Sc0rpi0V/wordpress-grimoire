<?php

use Sc0rpi0V\Components\AudioCompoundComponent; // Importation de la classe qui semble gérer un composant audio personnalisé.
use Sc0rpi0V\Components\InnerHtml; // Importation d'une classe pour manipuler le contenu HTML interne.

add_action('render_block_core/audio', 'domain_audio_render', 10, 3);
// Cette fonction est attachée au hook `render_block_core/audio` pour modifier ou personnaliser la manière dont le bloc audio est rendu dans Gutenberg.

function domain_audio_render(string $blockContent, array $block): string
{
    // Instanciation d'un composant audio composé personnalisé.
    $audioComponent = new AudioCompoundComponent();

    // Instanciation d'un outil pour manipuler le contenu HTML.
    $innerHtml = new InnerHtml();
    
    // Extraction de l'élément audio principal (balise <audio>) à partir du contenu du bloc.
    $audioElement = $innerHtml->getElement($blockContent, 'audio');
    
    // Extraction de l'élément figcaption (légende) à partir du contenu du bloc.
    $figCaptionElement = $innerHtml->getElement($blockContent, 'figcaption');

    // Vérifie si l'élément audio a été correctement extrait.
    if ($audioElement instanceof DOMElement) {
        // Récupère la source audio (attribut `src`) de la balise <audio>.
        $src = $audioElement->getAttribute('src');
        if (!empty($src)) {
            // Si une source est définie, elle est passée au composant audio.
            $audioComponent->getAudioComponent()->setSrc($src);
        }

        // Vérifie si l'attribut autoplay est défini sur la balise <audio>.
        if ($audioElement->hasAttribute('autoplay')) {
            // Active l'autoplay dans le composant audio.
            $audioComponent->getAudioComponent()->setAutoplay(true);
        }

        // Vérifie si l'attribut loop est défini sur la balise <audio>.
        if ($audioElement->hasAttribute('loop')) {
            // Active la lecture en boucle dans le composant audio.
            $audioComponent->getAudioComponent()->setLoop(true);
        }
    }

    // Vérifie si l'élément figcaption a été correctement extrait.
    if ($figCaptionElement instanceof DOMElement) {
        // Récupère le texte de la légende.
        $caption = $figCaptionElement->textContent;
        if (!empty($caption)) {
            // Si une légende est définie, elle est ajoutée comme enfant au composant figcaption.
            $audioComponent->getFigCaptionComponent()->addChild($caption);
        }
    }

    // Retourne le code HTML final généré par le composant audio personnalisé.
    return $audioComponent->getMarkup();
}
