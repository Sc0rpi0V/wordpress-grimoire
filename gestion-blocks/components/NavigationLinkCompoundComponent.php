<?php

namespace Sc0rpi0V\Components;

class NavigationLinkCompoundComponent extends TokenComponent
{
	private LinkComponent $link;

	public function __construct()
	{
		$this->link = new LinkComponent();
	}

	public function getLink(): LinkComponent
	{
		return $this->link;
	}

	public function getMarkup(): string
	{
		$this->setTagName('li');
		$this->addClass('wp-block-navigation-item');

		$this->addChild($this->getLink()->getMarkup());

		return parent::getMarkup();
	}
}
