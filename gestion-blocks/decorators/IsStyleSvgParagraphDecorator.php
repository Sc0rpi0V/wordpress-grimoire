<?php

namespace Sc0rpi0V\Decorators;

use Sc0rpi0V\Components\TokenComponent;
use Sc0rpi0V\Components\IconComponent;

class IsStyleSvgParagraphDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$classNames = 'relative px-xs lg:!px-4xl';

		return $classNames;
	}
}
