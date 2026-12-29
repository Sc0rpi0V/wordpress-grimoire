<?php

namespace Sc0rpi0V\Components;

class SummaryComponent extends TokenComponent
{
	public function getMarkup(): string
	{
		$this->setTagName('summary');
		$this->addClass('wp-block-details__summary');
		$this->addClass('cursor-pointer');

		$iconArrowDown = new IconComponent('arrow_bottom_details');
		$iconArrowDown->addAttribute('aria-label', 'Ouvrir le détail');

		$this->addChild($iconArrowDown->getMarkup());

		return parent::getMarkup();
	}
}
