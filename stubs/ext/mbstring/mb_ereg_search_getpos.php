<?php 

#ifdef HAVE_MBREGEX
#[\Until('8.6')]
function mb_ereg_search_getpos(): int
{
}
#ifdef HAVE_MBREGEX
#[\Deprecated(since: '8.6', message: "because the underlying library is no longer maintained")]
#[\Since('8.6')]
function mb_ereg_search_getpos(): int
{
}