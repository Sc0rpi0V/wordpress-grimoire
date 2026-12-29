<?php

namespace Sc0rpi0V\Decorators;

class IsStyleQuinconxDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$classNames =
			'grid grid-cols-[370fr_20fr_108fr_124fr] grid-rows-[52fr_108fr_20fr_204fr_110fr]';
		$classNames .=
			' md:grid-cols-[370fr_20fr_108fr_124fr] md:grid-rows-[52fr_108fr_20fr_204fr_110fr]';
		$classNames .=
			' lg:grid-cols-[370fr_20fr_108fr_124fr] lg:grid-rows-[52fr_108fr_20fr_204fr_110fr]';
		$classNames .=
			' [&_figure:nth-child(1)]:col-start-1 [&_figure:nth-child(1)]:col-span-1';
		$classNames .=
			' [&_figure:nth-child(2)]:col-start-3 [&_figure:nth-child(2)]:col-span-1';
		$classNames .=
			' [&_figure:nth-child(3)]:col-start-3 [&_figure:nth-child(3)]:col-span-2';
		$classNames .=
			' [&_figure:nth-child(1)]:row-start-1 [&_figure:nth-child(1)]:row-span-4';
		$classNames .=
			' [&_figure:nth-child(2)]:row-start-2 [&_figure:nth-child(2)]:row-span-1';
		$classNames .=
			' [&_figure:nth-child(3)]:row-start-4 [&_figure:nth-child(3)]:row-span-2';

		$classNames .=
			' [&_figure]:w-full [&_figure]:rounded-media [&_figure]:overflow-hidden [&_img]:w-full [&_img]:h-full [&_img]:object-cover';

		return $classNames;
	}
}
