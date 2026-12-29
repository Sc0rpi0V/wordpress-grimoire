<?php

namespace Sc0rpi0V\Decorators;

class EmbedDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		$classNames =
			'[&_iframe]:w-full [&_iframe]:h-full [&_iframe]:rounded-media [&_iframe]:aspect-video';

		$classNames .= ' [&.alignfull_>_iframe]:rounded-none';

		$classNames .= ' [&.alignfull_>_figcaption]:pl-global-padding';

		return $classNames;
	}
}
