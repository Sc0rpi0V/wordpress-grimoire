<?php

// Ajout d'une action lors de l'initialisation de WordPress pour enregistrer le style.
add_action('init', function () {
    // Définir les blocs auxquels ce style s'applique.
    $blocks = ['core/group'];

    // Parcourir chaque bloc pour appliquer les styles.
    foreach ($blocks as $block) {
        register_block_style($block, [
            // Nom unique du style.
            'name' => 'quinconx',

            // Libellé qui apparaît dans l'interface utilisateur de l'éditeur Gutenberg.
            'label' => __('Quinconx', 'domain'),

            // Définir le CSS en ligne pour le style "Quinconx".
            'inline_style' => '
                /* Style principal pour le bloc en quinconce */
                .wp-block-group.is-style-quinconx {
                    display: grid; /* Active la disposition en grille CSS. */
                    grid-template-columns: 370fr 20fr 108fr 124fr !important; /* Définit la largeur des colonnes. */
                    grid-template-rows: 52fr 108fr 20fr 204fr 110fr; /* Définit la hauteur des lignes. */
                }

                /* Style appliqué aux éléments <figure> à l’intérieur du groupe */
                .wp-block-group.is-style-quinconx figure {
                    width: 100%; /* Prend toute la largeur du conteneur parent. */
                    height: auto; /* Ajuste la hauteur automatiquement en fonction du contenu. */
                    overflow: hidden; /* Cache tout débordement de contenu. */
                    border-radius: 1rem; /* Applique des coins arrondis. */
                }

                /* Positionnement de la première figure dans la grille */
                .wp-block-group.is-style-quinconx figure:nth-child(1) {
                    grid-column: 1 / span 1; /* Place la figure dans la première colonne. */
                    grid-row: 1 / span 4; /* Étend la figure sur 4 lignes. */
                }

                /* Positionnement de la deuxième figure */
                .wp-block-group.is-style-quinconx figure:nth-child(2) {
                    grid-column: 3 / span 1; /* Place la figure dans la troisième colonne. */
                    grid-row: 2 / span 1; /* Étend la figure sur une seule ligne. */
                }

                /* Positionnement de la troisième figure */
                .wp-block-group.is-style-quinconx figure:nth-child(3) {
                    grid-column: 3 / span 2; /* Étend la figure sur les colonnes 3 et 4. */
                    grid-row: 4 / span 2; /* Étend la figure sur 2 lignes. */
                }

                /* Styles pour les images à l’intérieur des figures */
                .is-style-quinconx img {
                    width: 100%; /* L’image occupe toute la largeur disponible. */
                    height: 100%; /* L’image occupe toute la hauteur disponible. */
                    object-fit: cover; /* Ajuste l’image pour remplir le conteneur tout en conservant ses proportions. */
                }
            ',
        ]);
    }
});
