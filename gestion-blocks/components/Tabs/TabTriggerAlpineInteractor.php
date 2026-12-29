<?php

namespace Sc0rpi0V\Components\Tabs;

use Sc0rpi0V\Components\TokenComponent;

class TabTriggerAlpineInteractor
{
	private TokenComponent $component;

	public function __construct(TokenComponent $component)
	{
		$this->component = $component;
	}

	public function applyInteractions(array $attrs): void
	{
		// $this->component->addAttribute('data-tab-trigger', $attrs['tabId']);
		$this->component->addAttribute(
			'x-on:click',
			'currentTarget="' . $attrs['tabId'] . '"'
		);
	}
}
