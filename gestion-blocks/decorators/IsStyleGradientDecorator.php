<?php

namespace Sc0rpi0V\Decorators;

class IsStyleGradientDecorator implements StyleDecorator
{
	private $backgroundColor;
	private $mediaPosition;

	public function __construct($backgroundColor, $mediaPosition)
	{
		$this->backgroundColor = $backgroundColor;
		$this->mediaPosition = $mediaPosition;
	}

	public function getClassName(): string
	{
		$className = '';

		$backgroundColorClasses = [
			'primary-950' => 'before:from-primary-950 text-white',
			'primary-900' => 'before:from-primary-900 text-white',
			'primary-800' => 'before:from-primary-800 text-white',
			'primary-700' => 'before:from-primary-700 text-white',
			'primary-600' => 'before:from-primary-600 text-white',
			'primary-500' => 'before:from-primary-500 text-white',
			'primary-400' => 'before:from-primary-400',
			'primary-300' => 'before:from-primary-300',
			'primary-200' => 'before:from-primary-200',
			'primary-100' => 'before:from-primary-100',
			'primary-50' => 'before:from-primary-50',
			'secondary-600' => 'before:from-secondary-600',
			'secondary-500' => 'before:from-secondary-500',
			'secondary-400' => 'before:from-secondary-400',
			'secondary-300' => 'before:from-secondary-300',
			'secondary-200' => 'before:from-secondary-200',
			'secondary-100' => 'before:from-secondary-100',
			'secondary-50' => 'before:from-secondary-50',
			'secondary-10' => 'before:from-secondary-10',
			'deep-900' => 'before:from-deep-900',
			'deep-800' => 'before:from-deep-800',
			'deep-700' => 'before:from-deep-700',
			'deep-600' => 'before:from-deep-600',
			'deep-500' => 'before:from-deep-500',
			'deep-400' => 'before:from-deep-400',
			'deep-300' => 'before:from-deep-300',
			'deep-100' => 'before:from-deep-100',
			'deep-50' => 'before:from-deep-50',
			'deep-10' => 'before:from-deep-10',
			'deep-05' => 'before:from-deep-05',
			'white' => 'before:from-white',
			'green-700' => 'before:from-green-700',
			'green-600' => 'before:from-green-600',
			'green-500' => 'before:from-green-500',
			'green-100' => 'before:from-green-100',
			'green-50' => 'before:from-green-50',
			'yellow-800' => 'before:from-yellow-800',
			'yellow-700' => 'before:from-yellow-700',
			'yellow-500' => 'before:from-yellow-500',
			'yellow-100' => 'before:from-yellow-100',
			'yellow-50' => 'before:from-yellow-50',
			'red-700' => 'before:from-red-700',
			'red-600' => 'before:from-red-600',
			'red-500' => 'before:from-red-500',
			'red-400' => 'before:from-red-400',
			'red-100' => 'before:from-red-100',
			'red-50' => 'before:from-red-50',
		];

		if (
			!empty($this->backgroundColor) &&
			array_key_exists($this->backgroundColor, $backgroundColorClasses)
		) {
			$className = $backgroundColorClasses[$this->backgroundColor];
			$className .=
				' before:bg-gradient-to-t lg:before:bg-gradient-to-l before:to-transparent before:to-50%';
		}

		$className .= ' content-[""] relative';
		$className .=
			' before:block before:h-full before:w-full before:absolute before:inset-0 before:z-10';

		$className .= ' [&_[class*="content"]]:z-20';

		if (!empty($this->mediaPosition) && $this->mediaPosition == 'right') {
			$className .= ' before:bg-gradient-to-t lg:before:bg-gradient-to-r';
		}

		return $className;
	}
}
