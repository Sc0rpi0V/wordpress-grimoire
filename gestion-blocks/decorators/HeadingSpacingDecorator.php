<?php

namespace Sc0rpi0V\Decorators;

class HeadingSpacingDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return '[&_+_*]:mt-m [&_+_*]:md:mt-l [*_+_&]:mt-m [*_+_&]:md:mt-l [&.text-caption_+_*]:!mt-xs [&.text-caption_+_*]:md:!mt-xs';
	}
}
