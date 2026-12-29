<?php

namespace Sc0rpi0V\Decorators;

class IsStyleOverlapDecorator implements StyleDecorator
{
	private string $position;

	public function __construct(string $position)
	{
		$this->position = $position;
	}

	// overlap figure, paragraph and title
	private function getPositionClasses(): string
	{
		$positionClasses = [
			'position-top-left' => ' 
				[&_>_:nth-child(2)]:left-6 [&_>_:nth-child(2)]:lg:left-12 [&_>_:nth-child(2)]:top-0
				[&_>_:nth-child(3)]:translate-y-1/2 [&_>_:nth-child(3)]:right-12 [&_>_:nth-child(3)]:bottom-0
				[&_>_:nth-child(1)_+_figure]:-translate-y-1/2
				[&_>_:nth-child(1)_+_*]:-translate-y-10',

			'position-left-top' => ' 
				[&_>_:nth-child(2)]:top-6 [&_>_:nth-child(2)]:lg:top-12 [&_>_:nth-child(2)]:left-0
				[&_>_:nth-child(3)]:translate-x-1/2 [&_>_:nth-child(3)]:bottom-12 [&_>_:nth-child(3)]:right-0
				[&_>_:nth-child(1)_+_figure]:-translate-x-1/2 
				[&_>_:nth-child(1)_+_*]:-translate-x-10',

			'position-top-right' => ' 
				[&_>_:nth-child(2)]:right-6 [&_>_:nth-child(2)]:lg:right-12 [&_>_:nth-child(2)]:top-0
				[&_>_:nth-child(3)]:translate-y-1/2 [&_>_:nth-child(3)]:left-12 [&_>_:nth-child(3)]:bottom-0
				[&_>_:nth-child(1)_+_figure]:-translate-y-1/2
				[&_>_:nth-child(1)_+_*]:-translate-y-10',

			'position-right-top' => ' 
				[&_>_:nth-child(2)]:top-6 [&_>_:nth-child(2)]:lg:top-12 [&_>_:nth-child(2)]:right-0
				[&_>_:nth-child(3)]:-translate-x-1/2 [&_>_:nth-child(3)]:bottom-12 [&_>_:nth-child(3)]:left-0
				[&_>_:nth-child(1)_+_figure]:translate-x-1/2 
				[&_>_:nth-child(1)_+_*]:translate-x-10',

			'position-bottom-left' => ' 
				[&_>_:nth-child(2)]:left-6 [&_>_:nth-child(2)]:lg:left-12 [&_>_:nth-child(2)]:bottom-0
				[&_>_:nth-child(3)]:-translate-y-1/2 [&_>_:nth-child(3)]:right-12 [&_>_:nth-child(3)]:top-0
				[&_>_:nth-child(1)_+_figure]:translate-y-1/2	
				[&_>_:nth-child(1)_+_*]:translate-y-10',

			'position-left-bottom' => ' 
				[&_>_:nth-child(2)]:bottom-6 [&_>_:nth-child(2)]:lg:bottom-12 [&_>_:nth-child(2)]:left-0
				[&_>_:nth-child(3)]:translate-x-1/2 [&_>_:nth-child(3)]:top-12 [&_>_:nth-child(3)]:right-0
				[&_>_:nth-child(1)_+_figure]:-translate-x-1/2
				[&_>_:nth-child(1)_+_*]:-translate-x-10',

			'position-bottom-right' => ' 
				[&_>_:nth-child(2)]:right-6 [&_>_:nth-child(2)]:lg:right-12 [&_>_:nth-child(2)]:bottom-0
				[&_>_:nth-child(3)]:-translate-y-1/2 [&_>_:nth-child(3)]:left-12 [&_>_:nth-child(3)]:top-0
				[&_>_:nth-child(1)_+_figure]:translate-y-1/2
				[&_>_:nth-child(1)_+_*]:translate-y-10',

			'position-right-bottom' => ' 
				[&_>_:nth-child(2)]:bottom-6 [&_>_:nth-child(2)]:lg:bottom-12 [&_>_:nth-child(2)]:right-0
				[&_>_:nth-child(3)]:-translate-x-1/2 [&_>_:nth-child(3)]:top-12 [&_>_:nth-child(3)]:left-0
				[&_>_:nth-child(1)_+_figure]:translate-x-1/2
				[&_>_:nth-child(1)_+_*]:translate-x-10',
		];

		return $positionClasses[$this->position] ?? '';
	}

	// private function getPositionClassesForTitle(): string
	// {
	// 	$positionClasses = [
	// 		'position-top-left' =>
	// 			' [class*="&.text-caption_+_*"]:first-child:-translate-y-1/2 [class*="&.text-caption_+_*"]:first-child:left-[8%] [class*="&.text-caption_+_*"]:first-child:top-0 [class*="&.text-caption_+_*"]:nth-child(2):translate-y-1/2 [class*="&.text-caption_+_*"]:nth-child(2):right-[8%] [class*="&.text-caption_+_*"]:nth-child(2):bottom-0',
	// 		'position-left-top' =>
	// 			' [class*="&.text-caption_+_*"]:first-child:-translate-x-1/2 [class*="&.text-caption_+_*"]:first-child:top-[8%] [class*="&.text-caption_+_*"]:first-child:left-0 [class*="&.text-caption_+_*"]:nth-child(2):translate-x-1/2 [class*="&.text-caption_+_*"]:nth-child(2):bottom-[8%] [class*="&.text-caption_+_*"]:nth-child(2):right-0',
	// 		'position-top-right' =>
	// 			' [class*="&.text-caption_+_*"]:first-child:-translate-y-1/2 [class*="&.text-caption_+_*"]:first-child:right-[8%] [class*="&.text-caption_+_*"]:first-child:top-0 [class*="&.text-caption_+_*"]:nth-child(2):translate-y-1/2 [class*="&.text-caption_+_*"]:nth-child(2):left-[8%] [class*="&.text-caption_+_*"]:nth-child(2):bottom-0',
	// 		'position-right-top' =>
	// 			' [class*="&.text-caption_+_*"]:first-child:translate-x-1/2 [class*="&.text-caption_+_*"]:first-child:top-[8%] [class*="&.text-caption_+_*"]:first-child:right-0 [class*="&.text-caption_+_*"]:nth-child(2):-translate-x-1/2 [class*="&.text-caption_+_*"]:nth-child(2):bottom-[8%] [class*="&.text-caption_+_*"]:nth-child(2):left-0',
	// 		'position-bottom-left' =>
	// 			' [class*="&.text-caption_+_*"]:first-child:translate-y-1/2 [class*="&.text-caption_+_*"]:first-child:left-[8%] [class*="&.text-caption_+_*"]:first-child:bottom-0 [class*="&.text-caption_+_*"]:nth-child(2):-translate-y-1/2 [class*="&.text-caption_+_*"]:nth-child(2):right-[8%] [class*="&.text-caption_+_*"]:nth-child(2):top-0',
	// 		'position-left-bottom' =>
	// 			' [class*="&.text-caption_+_*"]:first-child:-translate-x-1/2 [class*="&.text-caption_+_*"]:first-child:bottom-[8%] [class*="&.text-caption_+_*"]:first-child:left-0 [class*="&.text-caption_+_*"]:nth-child(2):translate-x-1/2 [class*="&.text-caption_+_*"]:nth-child(2):top-[8%] [class*="&.text-caption_+_*"]:nth-child(2):right-0',
	// 		'position-bottom-right' =>
	// 			' [class*="&.text-caption_+_*"]:first-child:translate-y-1/2 [class*="&.text-caption_+_*"]:first-child:right-[8%] [class*="&.text-caption_+_*"]:first-child:bottom-0 [class*="&.text-caption_+_*"]:nth-child(2):-translate-y-1/2 [class*="&.text-caption_+_*"]:nth-child(2):left-[8%] [class*="&.text-caption_+_*"]:nth-child(2):top-0',
	// 		'position-right-bottom' =>
	// 			' [class*="&.text-caption_+_*"]:first-child:translate-x-1/2 [class*="&.text-caption_+_*"]:first-child:bottom-[8%] [class*="&.text-caption_+_*"]:first-child:right-0 [class*="&.text-caption_+_*"]:nth-child(2):-translate-x-1/2 [class*="&.text-caption_+_*"]:nth-child(2):top-[8%] [class*="&.text-caption_+_*"]:nth-child(2):left-0',
	// 	];

	// 	return $positionClasses[$this->position] ?? '';
	// }

	public function getClassName(): string
	{
		$classNames = 'grid grid-cols-1 grid-rows-1 relative w-fit';
		$classNames .=
			' [&_>_:first-child]:col-start-1 [&_>_:first-child]:col-span-1 [&_>_:first-child]:z-10';
		$classNames .=
			' [&_figure:nth-child(1)]:w-fit [&_figure:nth-child(1)]:rounded-media [&_figure:nth-child(1)]:overflow-hidden';
		$classNames .= ' [&_img]:object-cover';
		//$classNames .= ' [class*="&.text-caption_+_*"]:first-child:absolute [class*="&.text-caption_+_*"]:first-child:z-20';
		$classNames .= ' [&_>_:nth-child(2)]:z-20';
		$classNames .= ' [&_>_:nth-child(1)_~_*]:absolute';
		$classNames .= ' [&_>_:nth-child(1)_~_*]:m-0';
		$classNames .= ' [&_>_:nth-child(1)_~_*_>_mark]:m-0';
		$classNames .= ' [&_>_:nth-child(1)_+_*]:inline-block';
		$classNames .= ' [&_>_:nth-child(1)_+_*]:text-balance';

		$classNames .= $this->getPositionClasses();
		//$classNames .= $this->getPositionClassesForTitle();

		return $classNames;
	}
}
