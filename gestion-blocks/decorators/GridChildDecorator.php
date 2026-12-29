<?php

namespace Sc0rpi0V\Decorators;

class GridChildDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return '[&_>_*]:w-full [&_>_*]:h-full';
	}
}
