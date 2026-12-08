<?php 

#ifdef HAVE_MBREGEX
#[\Until('8.6')]
function mb_ereg_search_setpos(int $offset): bool
{
}
#ifdef HAVE_MBREGEX
#[\Deprecated(since: '8.6', message: "because the underlying library is no longer maintained")]
#[\Since('8.6')]
function mb_ereg_search_setpos(int $offset): bool
{
}