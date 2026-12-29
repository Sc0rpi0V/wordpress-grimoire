import { registerBlockVariation } from '@wordpress/blocks';
import { tableRowAfter } from '@wordpress/icons';
import { blocks } from './blocks';

let scope = ['transform'];

blocks.forEach((block) => {

    registerBlockVariation(block, {
        name: 'domain/tabs',
        title: "Déclencheur d'onglets",
        description: "Permet d'afficher le contenu d'un onglet lors du click sur ce bloc.",
        attributes: {
            isTabTrigger: true,
            tabId: '',
        },
        isActive: (attributes: { isTabTrigger?: boolean, tabId?: string }) => {
            return attributes?.isTabTrigger && attributes?.tabId;
        },
        scope: scope,
        icon: tableRowAfter,
    });
});