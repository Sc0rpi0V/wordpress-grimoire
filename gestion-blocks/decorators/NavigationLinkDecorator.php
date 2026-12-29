<?php

namespace Sc0rpi0V\Decorators;

class NavigationLinkDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$border = new BorderColorDecorator('transparent');

		return $border->getClassName();
	}
}
