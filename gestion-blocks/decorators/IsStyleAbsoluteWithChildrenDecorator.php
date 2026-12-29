<?php

namespace Sc0rpi0V\Decorators;

class IsStyleAbsoluteWithChildrenDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$classNames = 'relative';

		$classNames .= ' [&_>_.wp-block-group]:w-full';

		$classNames .=
			' [&_>_.wp-block-group]:absolute [&_>_.wp-block-group]:bottom-0 [&_>_.wp-block-group]:left-1/2 [&_>_.wp-block-group]:-translate-x-1/2 [&_>_.wp-block-group]:translate-y-1/2';

		return $classNames;
	}
}
