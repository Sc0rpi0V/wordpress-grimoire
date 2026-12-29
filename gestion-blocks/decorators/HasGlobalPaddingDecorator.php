<?php

namespace Sc0rpi0V\Decorators;

class HasGlobalPaddingDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return 'has-global-padding px-global-padding [&_>_.alignfull]:-mx-global-padding [&_>_.alignfull]:w-auto';
	}
}
