<?php 

#ifdef HAVE_MBREGEX
#[\Until('8.6')]
function mb_ereg_search_regs(?string $pattern = null, ?string $options = null): array|false
{
}
#ifdef HAVE_MBREGEX
/**
 * @return array<int|string, string|false>|false
 * @refcount 1
 */
#[\Deprecated(since: '8.6', message: "because the underlying library is no longer maintained")]
#[\Since('8.6')]
function mb_ereg_search_regs(?string $pattern = null, ?string $options = null): array|false
{
}