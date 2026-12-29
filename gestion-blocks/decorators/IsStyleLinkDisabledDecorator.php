<?php

namespace Sc0rpi0V\Decorators;

class IsStyleLinkDisabledDecorator implements StyleDecorator
{
	private string $color;

	public function __construct(string $color = '')
	{
		$this->color = $color;
	}

	public function getClassName(): string
	{
		$textColors = [
			'tonic' => 'disabled:text-secondary-100',
			'light' => 'disabled:text-deep-100',
			'dark' => 'disabled:text-deep-300',
		];

		$textColor = $textColors[$this->color] ?? '';

		return $textColor;
	}
}
