<?php

namespace Sc0rpi0V\Decorators;

class ColumnsSpacingDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return '[&_+_&]:mt-l [*_+_&]:mt-l [*_+_&]:md:mt-xl [*_+_&]:lg:mt-2xl [&_+_*]:mt-l [&_+_*]:md:mt-xl [&_+_*]:lg:mt-2xl [.alignwide_>_&_+_*]:mt-m [.alignwide_>_&_+_*]:md:mt-l [.alignwide_>_&_+_*]:lg:mt-xl [.aligndefault_>_&_+_*]:mt-s [.aligndefault_>_&_+_*]:md:mt-m [.aligndefault_>_&_+_*]:lg:mt-l';
	}
}
