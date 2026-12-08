<?php 

#ifdef HAVE_MBREGEX
#[\Until('8.6')]
function mb_ereg_replace_callback(string $pattern, callable $callback, string $string, ?string $options = null): string|false|null
{
}
#ifdef HAVE_MBREGEX
/** @refcount 1 */
#[\Deprecated(since: '8.6', message: "because the underlying library is no longer maintained")]
#[\Since('8.6')]
function mb_ereg_replace_callback(string $pattern, callable $callback, string $string, ?string $options = null): string|false|null
{
}