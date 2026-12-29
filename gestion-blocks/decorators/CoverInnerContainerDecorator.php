<?php

namespace Sc0rpi0V\Decorators;

class CoverInnerContainerDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return 'relative z-20';
	}
}
