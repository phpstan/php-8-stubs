<?php 

#ifdef HAVE_MBREGEX
#[\Until('8.6')]
function mb_ereg_search_init(string $string, ?string $pattern = null, ?string $options = null): bool
{
}
#ifdef HAVE_MBREGEX
#[\Deprecated(since: '8.6', message: "because the underlying library is no longer maintained")]
#[\Since('8.6')]
function mb_ereg_search_init(string $string, ?string $pattern = null, ?string $options = null): bool
{
}