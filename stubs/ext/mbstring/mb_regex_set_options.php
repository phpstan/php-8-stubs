<?php 

#ifdef HAVE_MBREGEX
#[\Until('8.6')]
function mb_regex_set_options(?string $options = null): string
{
}
#ifdef HAVE_MBREGEX
/** @refcount 1 */
#[\Deprecated(since: '8.6', message: "because the underlying library is no longer maintained")]
#[\Since('8.6')]
function mb_regex_set_options(?string $options = null): string
{
}