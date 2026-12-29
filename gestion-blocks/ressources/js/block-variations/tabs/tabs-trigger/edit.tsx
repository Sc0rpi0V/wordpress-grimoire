import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';
import { blocks } from './blocks';
import { useSelect } from '@wordpress/data';
import { store as blockEditorStore } from '@wordpress/block-editor';
import { cleanForSlug } from '@wordpress/url';

const withTabTriggerControls = createHigherOrderComponent((BlockEdit) => {
    return (props) => {
        const { attributes, setAttributes } = props;

        // On vérifie si c'est notre variation
        if (!blocks.includes(props.name)) {
            return <BlockEdit {...props} />;
        }

        const handleChangeTabTrigger = (isTabTrigger: boolean) => {
            setAttributes({
                isTabTrigger,
            });
        }

        const hasTabs = useSelect((select) => {
            const parentIds = select(blockEditorStore).getBlockParents(props.clientId);
            const parentBlocks = select(blockEditorStore).getBlocksByClientId(parentIds);
            return parentBlocks.some((block) => block?.attributes?.hasTabs);
        }, [props.clientId]);

        const handleChangeTabContainer = (value: string) => { 
            setAttributes({ tabId: cleanForSlug(value) }) 
        }

        if( ! hasTabs ){
            return <BlockEdit {...props} />;
        }

        return (
            <>
                <BlockEdit {...props} />
                <InspectorControls>
                    <PanelBody title="Onglets">
                        <ToggleControl
                            label={attributes?.isTabTrigger ? "Utiliser comme déclencheur" : "Ne pas utiliser comme déclencheur"}
                            checked={attributes?.isTabTrigger}
                            onChange={handleChangeTabTrigger}
                            __nextHasNoMarginBottom
                        />
                        { attributes?.isTabTrigger && (
                            <TextControl
                                label="Identifiant"
                                value={attributes?.tabId}
                                onChange={handleChangeTabContainer}
                                help="Cet identifiant doit être unique"
                            />
                        )}
                    </PanelBody>
                </InspectorControls>
            </>
        );
    };
}, 'withTabTriggerControls');

addFilter(
    'editor.BlockEdit',
    'domain/tab-trigger-controls',
    withTabTriggerControls,
    11
); 

const addHasTabsAttribute = (settings, name) => {
    // Check if it's the block you want to modify
    if (!blocks.includes(name)) {
        return settings
    }

    // Add or modify attributes
    return {
        ...settings,
        attributes: {
            ...settings.attributes,
            isTabTrigger: {
                type: 'boolean',
                default: false,
            },
            tabId: {
                type: 'string',
                default: '',
            }
        },
    };
};

addFilter(
    'blocks.registerBlockType',
    'domain/tab-container-attributes',
    addHasTabsAttribute
); 