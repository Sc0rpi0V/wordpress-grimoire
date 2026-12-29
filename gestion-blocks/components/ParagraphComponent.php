<?php

namespace Sc0rpi0V\Components;

class ParagraphComponent extends TokenComponent
{
	public function getMarkup(): string
	{
		$this->setTagName('p');

		return parent::getMarkup();
	}
}
