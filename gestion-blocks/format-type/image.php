<?php

add_action(
	'enqueue_block_editor_assets',
	'domain_enqueue_image_format_type_block_editor_assets'
);

function domain_enqueue_image_format_type_block_editor_assets()
{
	$assetsPath =
		get_stylesheet_directory() . '/assets/format-type/image/index.asset.php';

	if (file_exists($assetsPath)) {
		$assets = require $assetsPath;

		wp_enqueue_script(
			'details-with-custom-formats',
			get_stylesheet_directory_uri() . '/assets/format-type/image/index.js',
			$assets['dependencies']
		);
	}
}
