import { registerBlockVariation } from '@wordpress/blocks';
import { gallery } from '@wordpress/icons';
import { blocks } from './blocks';
import { OverlapPosition } from './types';

let scope = ['transform'];

blocks.forEach((block) => {
    if( block === 'core/group' ) {
        scope.push('inserter');
    }

    registerBlockVariation(block, {
        name: 'domain/group-overlap',
        title: "Chevauchement d'images",
        description: 'Permets de positionner des éléments en chevauchement suivant la position choisie.',
        attributes: {
            layout: 'constrained',
            className: 'is-style-overlap',
            position: 'top-top-right'
        },
        isActive: ({ className, position } : { className: string, position: OverlapPosition }) => {
            return className === 'is-style-overlap';
        },
        scope: scope,
        icon: gallery,
    });
});