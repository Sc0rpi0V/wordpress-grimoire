<?php

namespace Sc0rpi0V\Components\Icons;

use Sc0rpi0V\Components\TokenComponent;

class ArrowLeftIcon extends TokenComponent
{
	public function getMarkup(): string
	{
		return '<svg ' .
			$this->prepareAttributes() .
			' xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z"/></svg>';
	}
}
