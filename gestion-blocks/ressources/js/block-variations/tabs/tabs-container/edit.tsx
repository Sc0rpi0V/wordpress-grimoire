import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import { blocks } from './blocks';
import { useCallback } from '@wordpress/element';

const withTabContainerControls = createHigherOrderComponent((BlockEdit) => {
    return (props) => {
        const { attributes, setAttributes } = props;
        
        // On vérifie si c'est notre variation
        if (!blocks.includes(props.name)) {
            return <BlockEdit {...props} />;
        }

        const handleChangeTabContainer = useCallback((value: boolean) => {
            const newClassName = value ? 'has-tabs' : '';
            const updatedClassName = attributes.className
                .split(' ')
                .filter(item => item !== 'has-tabs')
                .concat(newClassName)
                .join(' ')
                .trim();

            setAttributes({
                hasTabs: value,
                className: updatedClassName,
            });
        }, [attributes.className]);

        return (
            <>
                <BlockEdit {...props} />
                <InspectorControls>
                    <PanelBody title="Onglets">
                        <ToggleControl
                            label={attributes?.hasTabs ? "Utiliser comme conteneur d'onglets" : "Ne pas utiliser comme conteneur d'onglets"}
                            checked={attributes?.hasTabs || false}
                            onChange={handleChangeTabContainer}
                            __nextHasNoMarginBottom
                        />
                    </PanelBody>
                </InspectorControls>
            </>
        );
    };
}, 'withTabContainerControls');

addFilter(
    'editor.BlockEdit',
    'domain/tab-container-controls',
    withTabContainerControls,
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
            hasTabs: {
                type: 'boolean',
                default: false,
            },
        },
    };
};

addFilter(
    'blocks.registerBlockType',
    'domain/tab-container-attributes',
    addHasTabsAttribute
); 