<?php

namespace Sc0rpi0V\Decorators;

use Sc0rpi0V\Components\LinkComponent;

class ExcerptButtonDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$classes = '-ml-6';

		$classes .= ' before:before-hover';

		$classes .= ' !gap-1 !underline-offset-2';

		return $classes;
	}
}
