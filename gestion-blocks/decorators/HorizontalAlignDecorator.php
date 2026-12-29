<?php

namespace Sc0rpi0V\Decorators;

class HorizontalAlignDecorator implements StyleDecorator
{
	private string $contentJustify = '';

	public function __construct(string $contentJustify)
	{
		$this->contentJustify = $contentJustify;
	}

	public function getClassName(): string
	{
		$flexContentClasses = [
			'left' => 'justify-start',
			'center' => 'items-center justify-center',
			'right' => 'items-end justify-end',
			'space-between' => 'justify-between',
		];

		$className = '';

		if (array_key_exists($this->contentJustify, $flexContentClasses)) {
			$className = $flexContentClasses[$this->contentJustify];
		}

		return $className;
	}
}
