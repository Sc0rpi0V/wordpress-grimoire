<?php

// class HasParentLayout
// {
// 	private array $block;

// 	public function __construct(array $block)
// 	{
// 		$this->block = $block;
// 	}

// 	public function hasParentLayout(): bool
// 	{
// 		return ! empty($this->block['parentLayout']);
// 	}

// 	public function hasParentLayoutFlex(): bool
// 	{
// 		if (! $this->hasParentLayout()) {
// 			return false;
// 		}

// 		if (!array_key_exists('type', $this->block['parentLayout'])) {
// 			return false;
// 		}

// 		return $this->block['parentLayout']['type'] === 'flex';
// 	}

// 	public function hasParentLayoutConstrained(): bool
// 	{
// 		if (! $this->hasParentLayout()) {
// 			return false;
// 		}

// 		if (!array_key_exists('type', $this->block['parentLayout'])) {
// 			return false;
// 		}

// 		return $this->block['parentLayout']['type'] === 'constrained';
// 	}

// 	public function hasParentLayoutStack(): bool
// 	{
// 		if (! $this->hasParentLayoutFlex()) {
// 			return false;
// 		}

// 		if (!array_key_exists('orientation', $this->block['parentLayout'])) {
// 			return false;
// 		}

// 		return $this->block['parentLayout']['orientation'] === 'vertical';
// 	}

// 	public function hasParentLayoutRow(): bool
// 	{
// 		if (! $this->hasParentLayoutFlex()) {
// 			return false;
// 		}

// 		return ! $this->hasParentLayoutStack();
// 	}
// }

function domain_has_parent_layout(array $block): bool
{
	if (!is_array($block)) {
		return false;
	}

	if (!array_key_exists('parentLayout', $block)) {
		return false;
	}

	return !empty($block['parentLayout']);
}

function domain_has_parent_layout_flex(array $block): bool
{
	if (!domain_has_parent_layout($block)) {
		return false;
	}

	if (!is_array($block['parentLayout'])) {
		return false;
	}

	if (!array_key_exists('type', $block['parentLayout'])) {
		return false;
	}

	return $block['parentLayout']['type'] === 'flex';
}

function domain_has_parent_layout_constrained(array $block): bool
{
	if (!domain_has_parent_layout($block)) {
		return false;
	}

	if (!is_array($block['parentLayout'])) {
		return false;
	}

	if (!array_key_exists('type', $block['parentLayout'])) {
		return false;
	}

	return $block['parentLayout']['type'] === 'constrained';
}

function domain_has_parent_layout_stack(array $block): bool
{
	if (!domain_has_parent_layout_flex($block)) {
		return false;
	}

	if (!is_array($block['parentLayout'])) {
		return false;
	}

	if (!array_key_exists('orientation', $block['parentLayout'])) {
		return false;
	}

	return $block['parentLayout']['orientation'] === 'vertical';
}

function domain_has_parent_layout_row(array $block): bool
{
	if (!domain_has_parent_layout_flex($block)) {
		return false;
	}

	return true;
}

function domain_has_parent_layout_grid(array $block): bool
{
	if (!domain_has_parent_layout($block)) {
		return false;
	}

	if (!is_array($block['parentLayout'])) {
		return false;
	}

	if (!array_key_exists('type', $block['parentLayout'])) {
		return false;
	}

	return $block['parentLayout']['type'] === 'grid';
}

function domain_has_global_padding($block)
{
	$layoutType = $block['attrs']['layout']['type'] ?? '';

	return $layoutType === 'constrained';
}
