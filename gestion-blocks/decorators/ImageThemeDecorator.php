<?php

namespace Sc0rpi0V\Decorators;

class ImageThemeDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$borderRadiusDecorator = new BorderRadiusDecorator('media');
		return $borderRadiusDecorator->getClassName();
	}
}
