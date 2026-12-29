import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { blocks } from './blocks';
import { OverlapPosition } from './types';

const withOverlapControls = createHigherOrderComponent((BlockEdit) => {
    return (props) => {
        const { attributes, setAttributes } = props;

        // On vérifie si c'est notre variation
        if (!blocks.includes(props.name) || !attributes?.className?.includes('is-style-overlap')) {
            return <BlockEdit {...props} />;
        }

        const positions = [
            { label: 'Haut Droite', value: 'top-right' },
            { label: 'Droite Haut', value: 'right-top' },
            { label: 'Droite Bas', value: 'right-bottom' },
            { label: 'Bas Droite', value: 'bottom-right' },
            { label: 'Haut Gauche', value: 'top-left' },
            { label: 'Gauche Haut', value: 'left-top' },
            { label: 'Gauche Bas', value: 'left-bottom' },
            { label: 'Bas Gauche', value: 'bottom-left' },
        ];

        const removePreviousStyleOverlap = (className) => {
            return className.replace(/\bposition-\S+/g, '').trim();
        }

        const handleChangePosition = (position: OverlapPosition) => {
            const newClassName = `${removePreviousStyleOverlap(attributes.className)} position-${position}`;
            setAttributes({
                position,
                className: newClassName
            });
        }

        return (
            <>
                <BlockEdit {...props} />
                <InspectorControls>
                    <PanelBody title="Position">
                        <SelectControl
                            label="Position"
                            value={attributes.position}
                            options={positions}
                            onChange={handleChangePosition}
                            __nextHasNoMarginBottom
                        />
                    </PanelBody>
                </InspectorControls>
            </>
        );
    };
}, 'withOverlapControls');

addFilter(
    'editor.BlockEdit',
    'domain/overlap-controls',
    withOverlapControls,
    11
); 