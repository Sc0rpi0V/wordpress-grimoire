<?php

namespace Sc0rpi0V\Decorators;

class GridDecorator implements StyleDecorator
{
	private int $columnCount;

	public function __construct(int $columnCount = 3)
	{
		$this->columnCount = $columnCount;
	}

	public function getClassName(): string
	{
		$gridClasses = [
			1 => 'grid-cols-1',
			2 => 'grid-cols-1 lg:grid-cols-2',
			3 => 'grid-cols-1 lg:grid-cols-3',
			4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
			5 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-5',
			6 => 'grid-cols-1 md:grid-cols-3 lg:grid-cols-6',
		];

		if (!array_key_exists($this->columnCount, $gridClasses)) {
			throw new \Exception('Invalid column count for grid decorator');
		}

		return 'grid' . ' ' . $gridClasses[$this->columnCount];
	}
}
