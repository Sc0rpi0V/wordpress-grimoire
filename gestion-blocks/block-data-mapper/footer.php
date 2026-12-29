<?php

use Sc0rpi0V\Decorators\BackgroundColorDecorator; // Décorateur pour ajouter une couleur de fond.
use Sc0rpi0V\Decorators\HasGlobalPaddingDecorator; // Décorateur pour ajouter un padding global.

add_filter('render_block_data', 'addFooterClasses', 10, 2);
// Ajoute un filtre pour modifier les données de rendu d'un bloc. Il est appliqué à tous les blocs avant qu'ils ne soient rendus.

function addFooterClasses(array $block, array $block_context): array
{
    // Vérifie si le bloc est un 'template-part' et si le slug du bloc est 'footer'.
    if (
        $block['blockName'] === 'core/template-part' &&
        isset($block['attrs']['slug']) &&
        $block['attrs']['slug'] === 'footer'
    ) {
        // Si le bloc est le pied de page, ajoute des classes spécifiques.

        // Crée un décorateur pour appliquer une couleur de fond (la couleur 'primary-950' ici).
        $backgroundDecorator = new BackgroundColorDecorator('primary-950');
        $classes[] = $backgroundDecorator->getClassName(); // Ajoute la classe pour la couleur de fond.

        // Crée un décorateur pour ajouter un padding global.
        $hasGloblaPaddingDecorator = new HasGlobalPaddingDecorator();
        $classes[] = $hasGloblaPaddingDecorator->getClassName(); // Ajoute la classe pour le padding global.

        // Ajoute des classes CSS personnalisées pour les éléments internes du footer.

        // Définit du padding vertical important pour le premier groupe dans le footer.
        $classes[] = '[&_.wp-block-group:first-child]:pt-2xl'; // Padding supérieur pour le premier groupe.
        $classes[] = '[&_.wp-block-group:first-child]:pb-2xl'; // Padding inférieur pour le premier groupe.

        // Supprime le padding vertical des éléments imbriqués dans le premier groupe.
        $classes[] = '[&_.wp-block-group_>_.wp-block-group]:py-0'; // Padding vertical de 0 pour les groupes imbriqués.

        // Ajoute une marge en haut pour les groupes suivis d'un séparateur (hr) ou de colonnes.
        $classes[] = '[&_.wp-block-group_>_.wp-block-group_+_hr]:mt-l'; // Marge supérieure pour les groupes suivis d'un hr.
        $classes[] = '[&_.wp-block-group_>_hr_+_.wp-block-columns]:mt-l'; // Marge supérieure pour les hr suivis de colonnes.

        // Définit un alignement en colonne pour le premier groupe et en ligne à partir de la taille "md" (moyenne).
        $classes[] = '[&_.wp-block-group_>_.wp-block-group:first-child]:flex-col'; // Flex en colonne pour le premier groupe.
        $classes[] = '[&_.wp-block-group_>_.wp-block-group:first-child]:md:flex-row'; // Flex en ligne à partir de "md".

        // Supprime les marges horizontales pour les groupes imbriqués.
        $classes[] = '[&_.wp-block-group_>_.wp-block-group:first-child_>_.wp-block-group]:mx-0'; // Supprime la marge horizontale pour les groupes imbriqués.

        // Ajoute une petite marge en haut pour les éléments de type paragraphe ou autres.
        $classes[] = '[&_.wp-block-group_p_+_*]:mt-2xs'; // Marge en haut pour les éléments de type paragraphe.

        // Applique des marges négatives pour les colonnes et les listes de navigation, et remet la marge à 0 à partir de la taille "md".
        $classes[] = '[&_.wp-block-group_.wp-block-columns_.wp-block-column_nav_ul_]:-ml-s '; // Marge négative pour la colonne de navigation.
        $classes[] = '[&_.wp-block-group_.wp-block-columns_.wp-block-column_nav_ul_]:md:ml-0'; // Marge remise à 0 pour la colonne à partir de "md".

        // Ajoute des marges négatives entre les éléments de liste de navigation.
        $classes[] = '[&_.wp-block-group_.wp-block-columns_.wp-block-column_nav_ul_li_+_li]:-mt-xs'; // Marge négative entre les éléments de liste de navigation.

        // Applique une règle CSS pour transformer les boutons en éléments de bloc.
        $classes[] = '[&_.wp-block-buttons]:block'; // Transforme les boutons en blocs.

        // Si le bloc possède une classe personnalisée, elle est ajoutée aux classes.
        if (!empty($block['attrs']['className'])) {
            $classes[] = $block['attrs']['className']; // Ajoute la classe personnalisée si elle existe.
        }

        // Met à jour l'attribut 'className' du bloc avec les classes calculées.
        $block['attrs']['className'] = implode(' ', $classes); // Implemente toutes les classes dans l'attribut 'className'.
    }

    // Retourne le bloc modifié.
    return $block;
}
