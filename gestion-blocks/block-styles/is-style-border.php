<?php

// Ajoute une action sur le hook 'init', qui est exécuté à chaque chargement de WordPress.
add_action('init', function () {
    // Définition d'un tableau contenant les blocs pour lesquels un style personnalisé sera ajouté.
    $blocks = ['core/image'];

    // Boucle sur chaque bloc spécifié dans le tableau $blocks.
    foreach ($blocks as $block) {
        // Enregistre un style personnalisé pour le bloc spécifié.
        register_block_style($block, [
            // Identifiant unique pour le style.
            'name' => 'border',
            
            // Nom du style tel qu'il apparaîtra dans l'interface utilisateur de l'éditeur Gutenberg.
            'label' => __('Border', 'domain'),
            
            // CSS appliqué directement en ligne lorsque ce style est sélectionné pour le bloc.
            'inline_style' => '
                /* Applique des styles au contenu du bloc "core/image" lorsqu\'il utilise le style "border". */
                .is-style-border img {
                    border-radius: 24px; /* Ajoute des coins arrondis de 24px à l\'image. */
                    border: 3px solid var(--wp--preset--color--secondary-500); /* Ajoute une bordure solide de 3px avec une couleur issue des presets WordPress. */
                }
            ',
        ]);
    }
});
