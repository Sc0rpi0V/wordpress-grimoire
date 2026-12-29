<?php

namespace Sc0rpi0V\Decorators;

class IsStyleCardDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return 'rounded-sm shadow-light';
	}
}
