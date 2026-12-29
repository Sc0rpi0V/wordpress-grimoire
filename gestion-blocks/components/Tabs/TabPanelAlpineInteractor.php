<?php

namespace Sc0rpi0V\Components\Tabs;

use Sc0rpi0V\Components\TokenComponent;

class TabPanelAlpineInteractor
{
	private TokenComponent $component;

	public function __construct(TokenComponent $component)
	{
		$this->component = $component;
	}

	public function applyInteractions(array $attrs): void
	{
		// $this->component->addAttribute('data-tab-panel', "true");
		$this->component->addAttribute('x-cloak', '');
		$this->component->addAttribute(
			'x-show',
			'currentTarget == "' . $attrs['tabTriggerId'] . '"'
		);
	}
}
