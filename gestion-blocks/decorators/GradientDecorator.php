<?php

namespace Sc0rpi0V\Decorators;

class GradientDecorator implements StyleDecorator
{
	private string $gradientValue;

	public function __construct(string $gradientValue)
	{
		$this->gradientValue = $gradientValue;
	}

	public function getClassName(): string
	{
		$gradientClasses = [
			'gradient-cover' =>
				'bg-gradient-to-tr from-deep-900 to-70% to-transparent',
		];

		$classNames = ['has-gradient'];

		if (array_key_exists($this->gradientValue, $gradientClasses)) {
			$classNames[] = $gradientClasses[$this->gradientValue];
		}

		return join(' ', $classNames);
	}
}
