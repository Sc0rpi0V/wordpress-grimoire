<?php

namespace Sc0rpi0V\Components;

class HrComponent extends TokenComponent
{
	public function getMarkup(): string
	{
		$this->setTagName('hr');
		$this->addClass('wp-block-separator');

		return parent::getMarkup();
	}
}
