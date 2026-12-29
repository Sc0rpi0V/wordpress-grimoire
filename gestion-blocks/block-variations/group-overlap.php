<?php

add_action(
	'enqueue_block_editor_assets',
	'domain_enqueue_group_overlap_block_variation_editor_assets'
);

function domain_enqueue_group_overlap_block_variation_editor_assets()
{
	$assetsPath =
		get_stylesheet_directory() .
		'/assets/block-variations/group-overlap/index.asset.php';

	if (file_exists($assetsPath)) {
		$assets = require $assetsPath;

		wp_enqueue_script(
			'domain-group-overlap',
			get_stylesheet_directory_uri() .
				'/assets/block-variations/group-overlap/index.js',
			$assets['dependencies']
		);
	}
}
