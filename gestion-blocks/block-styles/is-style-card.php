<?php

// Ajoute une action sur le hook 'init', qui est déclenché lors de l'initialisation de WordPress.
add_action('init', function () {
    // Définition d'un tableau contenant les blocs auxquels on souhaite ajouter un style personnalisé.
    $blocks = ['core/group'];

    // Boucle sur chaque bloc défini dans le tableau $blocks.
    foreach ($blocks as $block) {
        // Enregistre un style personnalisé pour le bloc spécifié.
        register_block_style($block, [
            // Identifiant unique pour ce style.
            'name' => 'card',
            
            // Libellé du style affiché dans l'éditeur Gutenberg.
            'label' => __('Style Card', 'domain'),
            
            // Définition des propriétés CSS personnalisées pour le style "card".
            'style_data' => [
                // Définition des espacements internes (padding).
                'spacing' => [
                    'padding' => [
                        'top' => 'var(--wp--preset--spacing--m)', /* Utilise un preset de taille moyenne pour le padding en haut. */
                        'right' => 'var(--wp--preset--spacing--s)', /* Utilise un preset de petite taille pour le padding à droite. */
                        'bottom' => 'var(--wp--preset--spacing--s)', /* Utilise un preset de petite taille pour le padding en bas. */
                        'left' => 'var(--wp--preset--spacing--m)', /* Utilise un preset de taille moyenne pour le padding à gauche. */
                    ],
                ],
                // Applique une ombre prédéfinie via un preset de style.
                'shadow' => 'var(--wp--preset--shadow--light)', /* Définit une ombre légère pour un effet "carte". */
                
                // Définit un rayon de bordure pour arrondir les coins.
                'border' => [
                    'radius' => '20px', /* Ajoute un rayon de 20px pour des coins arrondis. */
                ],
            ],
        ]);
    }
});
