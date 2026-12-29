<?php

namespace Sc0rpi0V\Components;

class QueryComponent extends TokenComponent
{
	public function getMarkup(): string
	{
		$this->addClass('wp-block-query');

		return parent::getMarkup();
	}
}
