<?php

namespace Sc0rpi0V\Decorators;

class IsStyleEmbedSlideDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$classNames = '[&_>_*]:w-full [&_>_*]:max-w-full';
		$classNames .= ' [&_details]:mb-0 [&_details]:mt-0 [&_summary]:-ml-s';

		return $classNames;
	}
}
