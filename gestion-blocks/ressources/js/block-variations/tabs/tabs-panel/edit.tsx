import { useSelect } from '@wordpress/data';
import { addFilter } from '@wordpress/hooks';
import { InspectorControls } from '@wordpress/block-editor';
import { createHigherOrderComponent } from '@wordpress/compose';
import { store as blockEditorStore } from '@wordpress/block-editor';
import { ComboboxControl, PanelBody, ToggleControl } from '@wordpress/components';
import { blocks } from './blocks';


const withTabPanelControls = createHigherOrderComponent((BlockEdit) => {
    return (props) => {
        const { attributes, setAttributes } = props;

        // On vérifie si c'est notre variation
        if (!blocks.includes(props.name)) {
            return <BlockEdit {...props} />;
        }

        const handleChangeTabPanel = (isTabPanel: boolean) => {
            setAttributes({
                isTabPanel,
            });
        }

        function getFlatenBlocks(blocks) {
            return blocks.flatMap((block) => block.innerBlocks.length > 0 ? getFlatenBlocks(block.innerBlocks) : block)
        }

        const tabTriggerIds = useSelect((select) => {
            const blocks = select(blockEditorStore).getBlocks();
            const flattenBlocks = getFlatenBlocks(blocks);
            const tabTriggerIds = flattenBlocks
                .filter((item) => item?.attributes?.tabId)
                ?.filter((item) => item !== '')
                ?.map((item) => item.attributes.tabId)

            return tabTriggerIds || []
        }, [props.clientId]);

        // console.log({tabTriggerIds});

        if( tabTriggerIds.length < 1){
            return <BlockEdit {...props} />;
        }

        return (
            <>
                <BlockEdit {...props} />
                <InspectorControls>
                    <PanelBody title="Onglets">
                        <ToggleControl
                            label={attributes?.isTabPanel ? "Utiliser comme onglet" : "Ne pas utiliser comme onglet"}
                            checked={attributes?.isTabPanel}
                            onChange={handleChangeTabPanel}
                            __nextHasNoMarginBottom
                        />
                        { attributes.isTabPanel && (
                            <ComboboxControl
                                __next40pxDefaultSize
                                __nextHasNoMarginBottom
                                label="À quel onglet est lié ce contenu ?"
                                value={attributes?.tabTriggerId}
                                onChange={(value) => setAttributes({ tabTriggerId: value })}
                                options={tabTriggerIds.map((item) => ({label: item, value: item}))}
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
    'domain/tab-panel-controls',
    withTabPanelControls,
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
            isTabPanel: {
                type: 'boolean',
                default: false,
            },
            tabTriggerId: {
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