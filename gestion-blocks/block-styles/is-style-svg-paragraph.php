<?php

// Ajout d'une action lors de l'initialisation de WordPress.
add_action('init', function () {
    // Spécifie les blocs auxquels ce style sera appliqué.
    $blocks = ['core/group'];

    foreach ($blocks as $block) {
        register_block_style($block, [
            // Nom unique pour identifier ce style.
            'name' => 'svg-paragraph',

            // Label visible dans l'éditeur WordPress.
            'label' => __('Svg Left On Paragraph', 'domain'),

            // CSS en ligne pour le style "Svg Left On Paragraph".
            'inline_style' => '
                /* Style principal pour le bloc */
                .wp-block-group.is-style-svg-paragraph {
                    padding-left: 10rem !important; /* Espace intérieur à gauche. */
                    padding-right: 10rem !important; /* Espace intérieur à droite. */
                    margin-bottom: 10rem !important; /* Espace extérieur en bas. */
                    margin-top: 10rem !important; /* Espace extérieur en haut. */
                    border-radius: 1rem; /* Coins arrondis pour le bloc. */
                }

                /* Ajout d\'un élément SVG avant le bloc */
                .wp-block-group.is-style-svg-paragraph:before {
                    content: ""; /* Permet d\'ajouter un contenu avant. */
                    position: absolute; /* Positionnement absolu. */
                    bottom: 0; /* Aligne le SVG en bas. */
                    left: -40px; /* Décale le SVG vers la gauche. */
                    width: 8rem; /* Largeur du SVG. */
                    height: 8rem; /* Hauteur du SVG. */
                    background-image: url("data:image/svg+xml,%3Csvg ... %3C/svg%3E"); /* SVG encodé en base64. */
                    background-repeat: no-repeat; /* Empêche la répétition de l\'image. */
                    background-size: contain; /* Redimensionne l\'image pour qu\'elle s\'adapte au conteneur. */
                    background-position: center; /* Centre l\'image dans son conteneur. */
                }
            ',
        ]);
    }
});
