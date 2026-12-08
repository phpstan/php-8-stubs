<?php 

#ifdef HAVE_GD_FREETYPE
/** @alias imageftbbox */
function imagettfbbox(float $size, float $angle, string $font_filename, string $string, array $options = []): array|false
{
}