<?php

namespace Sc0rpi0V\Components;

class PostTemplateComponent extends TokenComponent
{
	public function getMarkup(): string
	{
		$this->setTagName('ul');
		$this->addClass('wp-block-post-template');

		return parent::getMarkup();
	}
}
