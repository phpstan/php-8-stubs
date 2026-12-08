<?php 

#if defined(HAVE_IMAP2000) || defined(HAVE_IMAP2001)
/** @param resource $imap */
#[\Until('8.1')]
function imap_setacl($imap, string $mailbox, string $user_id, string $rights): bool
{
}
#if defined(HAVE_IMAP2000) || defined(HAVE_IMAP2001)
#[\Since('8.1')]
function imap_setacl(\IMAP\Connection $imap, string $mailbox, string $user_id, string $rights): bool
{
}