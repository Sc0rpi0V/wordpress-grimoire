<?php

add_action('init', function () {
	$blocks = ['core/cover'];

	foreach ($blocks as $block) {
		register_block_style($block, [
			'name' => 'cpts',
			'label' => __('Cpts', 'domain'),
			'style_data' => [],
		]);
	}
});
