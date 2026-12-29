<?php

namespace Sc0rpi0V\Decorators;

class IsStyleFirstChildDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$classes =
			'relative [&_>_*:first-child]:after:content-[" "] [&_>_*:first-child]:after:block [&_>_*:first-child]:after:pb-1/2 [&_>_*:first-child]:absolute [&_>_*:first-child]:top-0 [&_>_*:first-child]:-translate-y-1/2';

		// First child with text-center
		$classes .=
			' [&_>_*:first-child.text-center]:left-1/2 [&_>_*:first-child.text-center]:-translate-x-1/2';

		return $classes;
	}
}
