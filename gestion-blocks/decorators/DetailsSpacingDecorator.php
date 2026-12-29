<?php

namespace Sc0rpi0V\Decorators;

class DetailsSpacingDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return '[&_+_&]:mt-m [&_+_*]:mt-m [&_+_*]:md:mt-l [*_+_&]:mt-m [*_+_&]:md:mt-l';
	}
}
