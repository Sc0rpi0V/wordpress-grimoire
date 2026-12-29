/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useState, useMemo } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import {
	registerFormatType,
	useAnchor,
	removeFormat,
	getActiveFormat,
	applyFormat,
	unregisterFormatType,
} from '@wordpress/rich-text';
import { Popover, TabPanel } from '@wordpress/components';
import domReady from '@wordpress/dom-ready';

import {
	Icon,
	color as colorIcon,
	textColor as textColorIcon,
} from '@wordpress/icons';

import {
	ColorPalette,
	getColorClassName,
	useSettings,
	getColorObjectByColorValue,
	getColorObjectByAttributeValues,
	store as blockEditorStore,
} from '@wordpress/block-editor';

/**
 * Internal dependencies
 */
import { RichTextToolbarButton } from './rich-text-toolbar';

export const transparentValue = 'rgba(0, 0, 0, 0)';

const name = 'back-to/highlight';
const title = __('Highlight');

function TextColorEdit({
	value,
	onChange,
	isActive,
	activeAttributes,
	contentRef,
}) {
	const [allowCustomControl, colors = []] = useSettings(
		'color.custom',
		'color.palette',
	);

	const TABS = [
		{ name: 'color', title: __('Text') },
		{ name: 'backgroundColor', title: __('Background') },
	];

	const [isAddingColor, setIsAddingColor] = useState(false);

	const popoverAnchor = useAnchor({
		editableContentElement: contentRef.current,
		settings: { isActive },
	});

	const colorIndicatorStyle = useMemo(
		() =>
			fillComputedColors(
				contentRef.current,
				getActiveColors(value, name, colors),
			),
		[contentRef, value, colors],
	);

	return (
		<>
			<RichTextToolbarButton
				icon="editor-code"
				title={title}
				isActive={isActive}
				icon={
					<Icon
						icon={
							Object.keys(activeAttributes).length ? textColorIcon : colorIcon
						}
						style={colorIndicatorStyle}
					/>
				}
				onClick={() => setIsAddingColor(true)}
			/>
			{isAddingColor && (
				<Popover
					className="format-library__inline-color-popover"
					anchor={popoverAnchor}
				>
					<TabPanel
						className="my-tab-panel"
						onSelect={function noRefCheck() {}}
						tabs={TABS}
					>
						{(tab) => (
							<ColorPicker
								name={name}
								property={tab.name}
								value={value}
								onChange={onChange}
							/>
						)}
					</TabPanel>
				</Popover>
			)}
		</>
	);
}

function parseClassName(className = '', colorSettings) {
	return className.split(' ').reduce((accumulator, name) => {
		if (name.startsWith('has-') && name.endsWith('-color')) {
			const colorSlug = name
				.replace(/^has-/, '')
				.replace(/-background-color$/, '')
				.replace(/-color$/, '');
			const colorObject = getColorObjectByAttributeValues(
				colorSettings,
				colorSlug,
			);

			accumulator[
				name.endsWith('-background-color') ? 'backgroundColor' : 'color'
			] = colorObject.color;
		}

		return accumulator;
	}, {});
}

function getActiveColors(value, name, colorSettings) {
	const activeColorFormat = getActiveFormat(value, name);

	if (!activeColorFormat) {
		return {};
	}

	return {
		...parseClassName(activeColorFormat.attributes.class, colorSettings),
	};
}

function setColors(value, name, colorSettings, colors) {
	const { color, backgroundColor } = {
		...getActiveColors(value, name, colorSettings),
		...colors,
	};

	if (!color && !backgroundColor) {
		return removeFormat(value, name);
	}

	const classNames = [];
	const attributes = {};

	if (color) {
		const colorObject = getColorObjectByColorValue(colorSettings, color);

		if (colorObject) {
			classNames.push('has-text-color');
			classNames.push(getColorClassName('color', colorObject.slug));
		}
	}

	if (backgroundColor) {
		const backgroundColorObject = getColorObjectByColorValue(
			colorSettings,
			backgroundColor,
		);

		if (backgroundColorObject) {
			classNames.push('has-background');
			classNames.push('has-background-color');
			classNames.push(
				getColorClassName('background-color', backgroundColorObject.slug),
			);
		}
	}

	if (classNames.length) {
		attributes.class = classNames.join(' ');
	}

	return applyFormat(value, { type: name, attributes });
}

function ColorPicker({ name, property, value, onChange }) {
	const colors = useSelect((select) => {
		const { getSettings } = select(blockEditorStore);
		return getSettings().colors ?? [];
	}, []);
	const activeColors = useMemo(
		() => getActiveColors(value, name, colors),
		[name, value, colors],
	);

	return (
		<ColorPalette
			value={activeColors[property]}
			onChange={(color) => {
				onChange(setColors(value, name, colors, { [property]: color }));
			}}
		/>
	);
}

function fillComputedColors(element, { color, backgroundColor }) {
	if (!color && !backgroundColor) {
		return;
	}

	return {
		color: color || getComputedStyleProperty(element, 'color'),
		backgroundColor:
			backgroundColor === transparentValue
				? getComputedStyleProperty(element, 'background-color')
				: backgroundColor,
	};
}

export const highlight = {
	name,
	title,
	tagName: 'mark',
	className: 'has-highlight-color',
	attributes: {
		class: 'class',
	},
	edit: TextColorEdit,
};

registerFormatType('back-to/highlight', {
	...highlight,
	interactive: true,
});

domReady(() => {
	unregisterFormatType('core/text-color');
});
