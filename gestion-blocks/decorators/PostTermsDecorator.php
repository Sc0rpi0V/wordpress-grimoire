<?php

namespace Sc0rpi0V\Decorators;

class PostTermsDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return 'flex flex-wrap gap-2xs';
	}
}
