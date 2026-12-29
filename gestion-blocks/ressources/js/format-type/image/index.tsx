import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { DetailsEdit } from './DetailsEdit';

// Créer un HOC pour modifier les props du RichText
const accordionDetailsWithCustomFormats = createHigherOrderComponent((BlockEdit: any) => {
    return (props: any) => {
        // Vérifier si c'est le block details/accordion
        if (props.name !== 'core/details') {
            return <BlockEdit {...props} />;
        }
        
        return (
        <DetailsEdit {...props}/>
    );	
    };
}, 'accordionDetailsWithCustomFormats');

// Ajouter le filtre
addFilter(
    'editor.BlockEdit',
    'domain/accordion-with-custom-formats',
    accordionDetailsWithCustomFormats
);