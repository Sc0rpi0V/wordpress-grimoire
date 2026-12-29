<?php

// Ajoute une action sur le hook 'init', exécuté lors de l'initialisation de WordPress.
add_action('init', function () {
    // Définition d'un tableau contenant les blocs pour lesquels un style personnalisé sera ajouté.
    $blocks = ['core/media-text'];

    // Boucle sur chaque bloc spécifié dans le tableau $blocks.
    foreach ($blocks as $block) {
        // Enregistre un style personnalisé pour le bloc spécifié.
        register_block_style($block, [
            // Identifiant unique pour le style.
            'name' => 'gradient',
            
            // Libellé du style tel qu'il apparaîtra dans l'interface utilisateur de Gutenberg.
            'label' => __('Gradient', 'domain'),
            
            // Données de style définies avec des variables CSS et des presets du thème.
            'style_data' => [
                // Définition des couleurs pour le style personnalisé.
                'color' => [
                    // Définition d'un arrière-plan en dégradé.
                    'background' =>
                        'linear-gradient(135deg, var(--wp--preset--color--deep-10) 0%, var(--wp--preset--color--deep-10) 100%)',
                ],
            ],
        ]);
    }
});
