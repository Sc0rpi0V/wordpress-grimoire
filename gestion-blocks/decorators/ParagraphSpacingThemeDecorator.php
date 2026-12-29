<?php

namespace Sc0rpi0V\Decorators;

class ParagraphSpacingThemeDecorator implements StyleDecorator
{
	public function getClassName(): string
	{
		return '[&_+_*]:mt-xs [*_+_&]:mt-xs [&_+_.wp-block-group]:mt-m [&_+_.wp-block-group]:md:mt-l [&.text-caption_+_*]:!mt-xs [&.text-caption_+_*]:md:!mt-xs';
	}
}
