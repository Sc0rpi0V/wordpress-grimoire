<?php

namespace Sc0rpi0V\Components;

class SocialLinksComponent extends TokenComponent
{
	public function getMarkup(): string
	{
		$this->setTagName('ul');
		$this->addClass('wp-block-social-links');

		return parent::getMarkup();
	}
}
