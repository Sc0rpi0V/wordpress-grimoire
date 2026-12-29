<?php

add_action('init', function () {
    // Définir les blocs auxquels ce style sera appliqué
    $blocks = ['core/group'];

    foreach ($blocks as $block) {
        register_block_style($block, [
            'name' => 'two-img-icon-quinconx',  // Nom unique pour ce style
            'label' => __('Two Image Icon Quinconx', 'domain'),  // Libellé affiché dans l'éditeur WordPress

            'inline_style' => '
                /* Style de la grille pour le bloc */
                .wp-block-group.is-style-two-img-icon-quinconx {
                    display: grid;
                    grid-template-columns: 364fr 19fr 100fr 85fr !important; /* Définition des colonnes */
                    grid-template-rows: 51fr 169fr 16fr 55fr 45fr; /* Définition des lignes */
                }

                /* Style de base pour les éléments figure du bloc */
                .wp-block-group.is-style-two-img-icon-quinconx figure {
                    width: 100%;  /* Largeur 100% de l\'élément */
                    height: auto;  /* Hauteur auto pour maintenir l\'aspect ratio */
                    overflow: hidden;  /* Empêche tout débordement d\'éléments */
                    border-radius: 1rem;  /* Arrondi des coins */
                }

                /* Style des div à l\'intérieur des éléments figure */
                .wp-block-group.is-style-two-img-icon-quinconx figure > div {
                    height: 100%;  /* Hauteur à 100% */
                }

                /* Positionnement du premier élément figure dans la grille */
                .wp-block-group.is-style-two-img-icon-quinconx figure:nth-child(1) {
                    grid-column: 1 / span 1;  /* Positionnement en première colonne */
                    grid-row: 2 / span 3;  /* Occupation de 3 lignes (verticalement) */
                }

                /* Positionnement du deuxième élément figure dans la grille */
                .wp-block-group.is-style-two-img-icon-quinconx figure:nth-child(2) {
                    grid-column: 3 / span 2;  /* Positionnement en troisième colonne, étendue sur deux colonnes */
                    grid-row: 1 / span 2;  /* Occupation de 2 lignes (verticalement) */
                }

                /* Positionnement du troisième élément figure dans la grille */
                .wp-block-group.is-style-two-img-icon-quinconx figure:nth-child(3) {
                    grid-column: 3 / span 1;  /* Positionnement en troisième colonne */
                    grid-row: 4 / span 2;  /* Occupation de 2 lignes (verticalement) */
                }

                /* Style des images à l\'intérieur des figures */
                .is-style-two-img-icon-quinconx img {
                    width: 100%;  /* Largeur 100% pour que l\'image remplisse l\'élément */
                    height: 100%;  /* Hauteur 100% pour que l\'image remplisse l\'élément */
                    object-fit: cover;  /* Maintient l\'aspect ratio de l\'image tout en couvrant l\'élément */
                }
            ',
        ]);
    }
});
