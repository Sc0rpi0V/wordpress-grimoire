<?php

namespace Sc0rpi0V\Decorators;

class CoverOverlayDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return 'absolute w-full h-full z-10';
	}
}
