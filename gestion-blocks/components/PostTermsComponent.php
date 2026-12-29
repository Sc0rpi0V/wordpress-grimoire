<?php

namespace Sc0rpi0V\Components;

class PostTermsComponent extends TokenComponent
{
	public function getMarkup(): string
	{
		$this->setTagName('div');
		$this->addClass('wp-block-post-terms');

		return parent::getMarkup();
	}
}
