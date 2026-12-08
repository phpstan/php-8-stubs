<?php 

#if defined(HAVE_IMAP2000) || defined(HAVE_IMAP2001)
/** @param resource $imap */
#[\Until('8.1')]
function imap_get_quotaroot($imap, string $mailbox): array|false
{
}
#if defined(HAVE_IMAP2000) || defined(HAVE_IMAP2001)
#[\Since('8.1')]
function imap_get_quotaroot(\IMAP\Connection $imap, string $mailbox): array|false
{
}