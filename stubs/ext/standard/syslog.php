<?php 

#ifdef HAVE_SYSLOG_H
#[\Until('8.2')]
function syslog(int $priority, string $message): bool
{
}
#ifdef HAVE_SYSLOG_H
#[\Since('8.2')]
function syslog(int $priority, string $message): true
{
}