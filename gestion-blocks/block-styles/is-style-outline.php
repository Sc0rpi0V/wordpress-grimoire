<?php

// Ajoute une action sur le hook 'init', qui est exécuté lors de l'initialisation de WordPress.
add_action('init', function () {
    // Définition d'un tableau contenant les blocs auxquels un style personnalisé sera ajouté.
    $blocks = ['core/button'];

    // Boucle sur chaque bloc défini dans le tableau $blocks.
    foreach ($blocks as $block) {
        // Enregistre un style personnalisé pour le bloc spécifié.
        register_block_style($block, [
            // Identifiant unique pour ce style.
            'name' => 'outline',

            // Libellé du style tel qu'il apparaît dans l'interface utilisateur de Gutenberg.
            'label' => __('Outline', 'domain'),

            // Définition des propriétés dynamiques via `style_data`.
            'style_data' => [
                // Propriétés typographiques appliquées au style "Outline".
                'typography' => [
                    'fontWeight' => '700', /* Définit un poids de police épais (gras). */
                ],
                // Propriétés de bordure appliquées au style "Outline".
                'border' => [
                    'radius' => 'none', /* Pas de bordures arrondies (angles droits). */
                    'color' => 'currentColor', /* La couleur de la bordure est identique à la couleur du texte. */
                ],
                // Propriétés de couleur appliquées au style "Outline".
                'color' => [
                    'background' => 'transparent', /* L'arrière-plan est transparent. */
                    'text' => 'var(--wp--preset--color--tonic)', /* La couleur du texte utilise un preset de couleur. */
                ],
            ],
        ]);
    }
});
