<?php

namespace Sc0rpi0V\Decorators;

class ButtonThemeDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return 'text-light-title font-bold';
	}
}
