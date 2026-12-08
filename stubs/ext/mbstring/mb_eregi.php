<?php 

#ifdef HAVE_MBREGEX
/** @param array $matches */
#[\Until('8.6')]
function mb_eregi(string $pattern, string $string, &$matches = null): bool
{
}
#ifdef HAVE_MBREGEX
/** @param array $matches */
#[\Deprecated(since: '8.6', message: "because the underlying library is no longer maintained")]
#[\Since('8.6')]
function mb_eregi(string $pattern, string $string, &$matches = null): bool
{
}