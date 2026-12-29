<?php

namespace Sc0rpi0V\Decorators;

class IsStyleOutlineHoverDecorator implements StyleDecorator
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
			'light' => 'hover:text-white',
			'dark' => 'hover:text-deep-900',
		];

		$borderColors = [
			'tonic' => 'hover:border-secondary-600',
			'light' => 'hover:border-white',
			'dark' => 'hover:border-deep-900',
		];

		$backgroundColor = [
			'tonic' => 'hover:bg-secondary-50',
			'light' => 'hover:bg-white hover:bg-opacity-10',
			'dark' => 'hover:bg-deep-10',
		];

		$textColor = $textColors[$this->color] ?? '';
		$borderColor = $borderColors[$this->color] ?? '';
		$backgroundColor = $backgroundColor[$this->color] ?? '';

		$classNames = [];
		$classNames[] = $textColor;
		$classNames[] = $borderColor;
		$classNames[] = $backgroundColor;
		$classNames[] = 'transition ease-in duration-300';

		return implode(' ', $classNames);
	}
}
