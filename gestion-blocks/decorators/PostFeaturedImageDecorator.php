<?php

namespace Sc0rpi0V\Decorators;

class PostFeaturedImageDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return '[&_img]:w-full [&_img]:rounded-media [&_img]:object-cover';
	}
}
