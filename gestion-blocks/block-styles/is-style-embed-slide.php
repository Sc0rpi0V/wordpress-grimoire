<?php

add_action('init', function () {
	$blocks = ['core/column'];

	foreach ($blocks as $block) {
		register_block_style($block, [
			'name' => 'embed-slide',
			'label' => __('Embed in slide', 'domain'),
		]);
	}
});
