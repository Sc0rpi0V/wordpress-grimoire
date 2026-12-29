<?php

namespace Sc0rpi0V\Components\Tabs;

use Sc0rpi0V\Components\TokenComponent;

class TabContainerAlpineInteractor
{
	private TokenComponent $component;

	public function __construct(TokenComponent $component)
	{
		$this->component = $component;
	}

	public function applyInteractions(): void
	{
		$this->addDebugInfo();
		// $this->component->addAttribute('data-tab-panel', "true");
		$this->component->addAttribute('x-data', '{ currentTarget: "monid1" }');
	}

	private function addDebugInfo(): void
	{
		$this->component->addChild(
			'<pre>Current Target: <span x-text="currentTarget"></span></pre>'
		);
	}
}
