<?php 

#ifdef HAVE_SYSLOG_H
/* syslog.c */
#[\Until('8.2')]
function openlog(string $prefix, int $flags, int $facility): bool
{
}
#ifdef HAVE_SYSLOG_H
/* syslog.c */
#[\Since('8.2')]
function openlog(string $prefix, int $flags, int $facility): true
{
}