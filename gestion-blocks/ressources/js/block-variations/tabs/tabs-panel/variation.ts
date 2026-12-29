import { registerBlockVariation } from '@wordpress/blocks';
import { tableRowAfter } from '@wordpress/icons';
import { blocks } from './blocks';

let scope = ['transform'];

blocks.forEach((block) => {

    registerBlockVariation(block, {
        name: 'domain/tab-panel',
        title: "Panneau d'onglet",
        description: "Ce bloc est caché par défaut. Permet d'afficher le contenu d'un onglet au click sur le déclencheur.",
        attributes: {
            isTabPanel: true,
            tabId: '',
        },
        isActive: (attributes: { isTabPanel?: boolean, tabId?: string }) => {
            return attributes?.isTabPanel && attributes?.tabId;
        },
        scope: scope,
        icon: tableRowAfter,
    });
});