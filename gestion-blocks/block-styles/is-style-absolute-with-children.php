<?php

// Ajoute une action sur le hook 'init', qui est déclenché à chaque chargement de WordPress.
add_action('init', function () {
    // Définition d'un tableau contenant les blocs pour lesquels on souhaite enregistrer des styles personnalisés.
    $blocks = ['core/group'];

    // Boucle sur chaque bloc défini dans le tableau $blocks.
    foreach ($blocks as $block) {
        // Enregistre un style personnalisé pour le bloc spécifié.
        register_block_style($block, [
            // Identifiant unique pour le style.
            'name' => 'absolute-with-children',
            
            // Nom du style tel qu'il apparaîtra dans l'interface utilisateur de l'éditeur Gutenberg.
            'label' => __('Absolute with children', 'domain'),
            
            // CSS appliqué directement en ligne lorsque ce style est sélectionné pour le bloc.
            'inline_style' => '
                /* Applique des styles au bloc de type "core/group" avec le style "absolute-with-children" */
                .wp-block-group.is-style-absolute-with-children {
                    position: relative !important; /* Définit une position relative pour permettre aux enfants de se positionner de manière absolue. */
                    padding-bottom: 15rem; /* Ajoute un espace en bas pour le positionnement des enfants. */
                }

                /* Cible le bloc suivant immédiatement après un bloc "absolute-with-children" */
                .wp-block-group.is-style-absolute-with-children + .wp-block-group {
                    padding-top: 15rem; /* Ajoute un espace en haut pour éviter que les blocs ne se chevauchent visuellement. */
                }

                /* Cible un enfant avec le style "is-style-svg-paragraph" à l\'intérieur d\'un bloc "absolute-with-children" */
                .wp-block-group.is-style-absolute-with-children > .is-style-svg-paragraph {
                    position: absolute; /* Position absolue par rapport au parent (le bloc "absolute-with-children"). */
                    bottom: 0; /* Positionne cet élément au bas du bloc parent. */
                    margin-left: 50% !important; /* Centre horizontalement l\'élément par rapport au parent. */
                    transform: translate(-50%, 50%); /* Recentre l\'élément en ajustant sa position selon les axes X et Y. */
                    margin-top: 0 !important; /* Supprime toute marge en haut. */
                    margin-bottom: 0 !important; /* Supprime toute marge en bas. */
                    z-index: 10; /* Positionne l\'élément au-dessus des autres grâce à une priorité d\'affichage. */
                    width: calc(100% - 2rem); /* Ajuste la largeur à presque 100%, en laissant un espace de 2rem. */
                }
            ',
        ]);
    }
});
