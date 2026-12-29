<?php

add_action('init', function () {
	$blocks = ['core/details'];

	foreach ($blocks as $block) {
		register_block_style($block, [
			'name' => 'details-embed',
			'label' => __('Details for embed', 'domain'),
		]);
	}
});
