<?php

// Ajoute une action sur le hook 'init', qui est exécuté lors de l'initialisation de WordPress.
add_action('init', function () {
    // Définition d'un tableau contenant les blocs auxquels on souhaite ajouter un style personnalisé.
    $blocks = ['core/column'];

    // Boucle sur chaque bloc défini dans le tableau $blocks.
    foreach ($blocks as $block) {
        // Enregistre un style personnalisé pour le bloc spécifié.
        register_block_style($block, [
            // Identifiant unique pour ce style.
            'name' => 'first-child',
            
            // Libellé du style affiché dans l'éditeur Gutenberg.
            'label' => __('First Child', 'domain'),
            
            // CSS appliqué directement en ligne lorsque ce style est sélectionné pour le bloc.
            'inline_style' => '
                /* Applique un positionnement relatif au bloc "core/column" utilisant le style "first-child". */
                .is-style-first-child {
                    position: relative; /* Nécessaire pour permettre aux enfants de se positionner de manière absolue. */
                }

                /* Cible le premier élément enfant direct du bloc "first-child". */
                .is-style-first-child > *:first-child {
                    position: absolute; /* Position absolue pour ce premier enfant. */
                    top: 0; /* Positionne l’élément au sommet du conteneur parent. */
                    transform: translateY(-50%); /* Le déplace vers le haut pour le centrer verticalement. */
                }

                /* Ajoute un centrage horizontal pour le premier enfant avec la classe "text-center". */
                .is-style-first-child > *:first-child.text-center {
                    left: 50%; /* Centre l’élément horizontalement dans le conteneur. */
                    transform: translateY(-50%) translateX(-50%); /* Combine le centrage horizontal et vertical. */
                }
            ',

            // Option pour inclure des données de style supplémentaires (non utilisé ici).
            'style_data' => [],
        ]);
    }
});
