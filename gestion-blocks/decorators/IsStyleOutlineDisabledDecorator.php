<?php

namespace Sc0rpi0V\Decorators;

class IsStyleOutlineDisabledDecorator implements StyleDecorator
{
	private string $color;

	public function __construct(string $color = '')
	{
		$this->color = $color;
	}

	public function getClassName(): string
	{
		$textColors = [
			'tonic' => 'disabled:text-secondary-300',
			'light' => 'disabled:text-deep-100',
			'dark' => 'disabled:text-deep-300',
		];

		$borderColors = [
			'tonic' => 'disabled:border-secondary-300',
			'light' => 'disabled:border-deep-100',
			'dark' => 'disabled:border-deep-300',
		];

		$backgroundColors = [
			'tonic' => 'disabled:bg-secondary-10',
			'light' => 'disabled:bg-white',
			'dark' => 'disabled:bg-deep-05',
		];

		$textColor = $textColors[$this->color] ?? '';
		$borderColor = $borderColors[$this->color] ?? '';
		$backgroundColor = $backgroundColors[$this->color] ?? '';

		$classNames = [];
		$classNames[] = $backgroundColor;
		$classNames[] = $borderColor;
		$classNames[] = $textColor;

		return implode(' ', $classNames);
	}
}
