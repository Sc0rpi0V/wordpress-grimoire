import { registerBlockVariation } from '@wordpress/blocks';
import { tableRowAfter } from '@wordpress/icons';
import { blocks } from './blocks';

let scope = ['transform', 'inserter'];

blocks.forEach((block) => {
    registerBlockVariation(block, {
        name: 'domain/tabs',
        title: "Conteneur d'onglets",
        description: "Créer un conteneur d'onglets.",
        attributes: {
            hasTabs: true,
            dataTabs: '',
            className: 'has-tabs',
        },
        isActive: (attributes: { hasTabs?: boolean, className?: string }) => {
            return attributes?.hasTabs;
        },
        scope: scope,
        icon: tableRowAfter,
    });
});