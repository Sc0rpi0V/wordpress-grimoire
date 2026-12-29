<?php

// Ajoute une action au moment de l'initialisation de WordPress pour enregistrer des styles personnalisés.
add_action('init', function () {
    // Définition d'un tableau des blocs pour lesquels ce style sera appliqué.
    $blocks = ['core/group'];

    // Parcourt chaque bloc défini dans le tableau pour y enregistrer le style.
    foreach ($blocks as $block) {
        register_block_style($block, [
            // Identifiant unique pour le style.
            'name' => 'overlap',

            // Libellé du style tel qu'il apparaîtra dans l'interface utilisateur de l'éditeur Gutenberg.
            'label' => __('Overlap', 'domain'),

            // Styles CSS en ligne appliqués au style "Overlap".
            'inline_style' => '
                /* Définit le conteneur principal du bloc avec un affichage en grille pour la superposition. */
                .wp-block-group.is-style-overlap {
                    display: grid;
                    grid-template-columns: 1; /* Une seule colonne. */
                    grid-template-rows: 1; /* Une seule ligne. */
                    position: relative; /* Permet de positionner les éléments internes de manière absolue. */
                }

                /* Cible les éléments <figure> et les contenus rich-text à l’intérieur du groupe. */
                .wp-block-group.is-style-overlap figure,
                .wp-block-group.is-style-overlap [class*="rich-text"] {
                    width: 100%; /* Prend toute la largeur du conteneur parent. */
                    height: auto; /* S\'adapte à la hauteur du contenu. */
                    overflow: hidden; /* Cache les débordements. */
                    border-radius: 1rem; /* Ajoute des coins arrondis. */
                    grid-column: 1 / span 1; /* Étend l\'élément sur la colonne unique. */
                    grid-row: 1 / span 1; /* Étend l\'élément sur la ligne unique. */
                }

                /* Applique un ordre z-index spécifique pour les éléments superposés. */
                .wp-block-group.is-style-overlap figure:first-child,
                .wp-block-group.is-style-overlap [class*="rich-text"]:first-child {
                    z-index: 10; /* Premier élément placé en arrière-plan. */
                }

                .wp-block-group.is-style-overlap figure:nth-child(2),
                .wp-block-group.is-style-overlap [class*="rich-text"]:nth-child(2) {
                    z-index: 20; /* Deuxième élément superposé par-dessus. */
                }

                /* Applique des positionnements spécifiques pour les éléments suivant un modèle en grille. */
                .wp-block-group.is-style-overlap figure:first-child + *,
                .wp-block-group.is-style-overlap [class*="rich-text"]:first-child + * {
                    position: absolute; /* Permet un positionnement précis. */
                    width: auto; /* Largeur dynamique. */
                }

                /* Positionnement spécifique pour un élément en haut à gauche. */
                .wp-block-group.is-style-overlap.position-top-left figure:first-child + *,
                .wp-block-group.is-style-overlap.position-top-left [class*="rich-text"]:first-child + * {
                    top: 0;
                    left: 8%;
                    transform: translateY(-50%);
                }

                /* Deuxième élément en bas à droite. */
                .wp-block-group.is-style-overlap.position-top-left figure:nth-child(2) + *,
                .wp-block-group.is-style-overlap.position-top-left [class*="rich-text"]:nth-child(2) + * {
                    bottom: 0;
                    right: 8%;
                    transform: translateY(50%);
                }

                /* Ajout de variantes pour différentes combinaisons de positionnements. */
                .wp-block-group.is-style-overlap.position-left-top figure:first-child + *,
                .wp-block-group.is-style-overlap.position-left-top [class*="rich-text"]:first-child + * {
                    top: 8%;
                    left: 0;
                    transform: translateX(-50%);
                }

                /* Suite de déclinaisons pour différents placements top-left, right-top, etc. */
                .wp-block-group.is-style-overlap.position-bottom-right figure:first-child + *,
                .wp-block-group.is-style-overlap.position-bottom-right [class*="rich-text"]:first-child + * {
                    bottom: 0;
                    right: 8%;
                    transform: translateY(50%);
                }

                /* Style d\'image : couvre complètement le conteneur parent avec un ajustement parfait. */
                .is-style-overlap figure:first-child img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover; /* Ajuste l\'image pour remplir son conteneur. */
                }
            ',
        ]);
    }
});
