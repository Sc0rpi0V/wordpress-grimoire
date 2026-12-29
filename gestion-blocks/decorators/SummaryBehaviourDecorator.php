<?php

namespace Sc0rpi0V\Decorators;

class SummaryBehaviourDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$classNames = ' relative cursor-pointer rounded-lg';

		$classNames .= ' marker:content-none marker:hidden';

		$classNames .= ' flex items-center';

		$classNames .=
			' [&_svg]:origin-center [&_svg]:rotate-[0deg] [&_svg]:transition-transform [&_svg]:duration-300 [&_svg]:ease-in-out';

		return $classNames;
	}
}
