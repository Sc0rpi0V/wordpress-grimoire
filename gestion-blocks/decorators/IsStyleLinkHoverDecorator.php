<?php

namespace Sc0rpi0V\Decorators;

class IsStyleLinkHoverDecorator implements StyleDecorator
{
	private string $color;

	public function __construct(string $color = '')
	{
		$this->color = $color;
	}

	public function getClassName(): string
	{
		$textColors = [
			'tonic' => 'hover:text-secondary-600',
			'light' => 'hover:text-deep-10',
			'dark' => 'hover:text-deep-900',
		];

		$textColor = $textColors[$this->color] ?? '';

		$classNames = [];
		$classNames[] = $textColor;
		$classNames[] = 'transition ease-in duration-300';

		return implode(' ', $classNames);
	}
}
