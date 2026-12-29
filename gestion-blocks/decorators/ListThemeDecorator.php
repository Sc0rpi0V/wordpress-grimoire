<?php

namespace Sc0rpi0V\Decorators;

class ListThemeDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return 'pl-6 [*_+_&]:mt-xs [&_+_*]:mt-xs [li_>_&]:mt-xs';
	}
}
