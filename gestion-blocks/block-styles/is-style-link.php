<?php

// Ajoute une action sur le hook 'init', qui est exécuté lors de l'initialisation de WordPress.
add_action('init', function () {
    // Définition d'un tableau contenant les blocs auxquels on souhaite ajouter un style personnalisé.
    $blocks = ['core/button'];

    // Boucle sur chaque bloc défini dans le tableau $blocks.
    foreach ($blocks as $block) {
        // Enregistre un style personnalisé pour le bloc spécifié.
        register_block_style($block, [
            // Identifiant unique pour ce style.
            'name' => 'link',
            
            // Libellé du style tel qu'il apparaîtra dans l'interface utilisateur de Gutenberg.
            'label' => __('Link', 'domain'),
            
            // Définition des propriétés dynamiques via `style_data`.
            'style_data' => [
                // Propriétés typographiques appliquées au style "Link".
                'typography' => [
                    'textDecoration' => 'underline', /* Ajoute une ligne de soulignement au texte. */
                    'textDecorationColor' => 'var(--wp--preset--color--secondary-500)', /* Définit la couleur du soulignement en utilisant un preset de couleur. */
                    'textUnderlineOffset' => '4px', /* Ajoute un espace de 4px entre le texte et la ligne de soulignement. */
                    'fontWeight' => '700', /* Définit un poids de police épais (gras). */
                ],
                // Propriétés de couleur appliquées au style "Link".
                'color' => [
                    'background' => 'transparent', /* L'arrière-plan du bouton est transparent. */
                    'text' => 'var(--wp--preset--color--secondary-500)', /* La couleur du texte est définie par un preset de couleur secondaire. */
                ],
            ],
        ]);
    }
});
