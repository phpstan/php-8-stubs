<?php 

#ifdef HAVE_SYSLOG_H
#[\Until('8.2')]
function closelog(): bool
{
}
#ifdef HAVE_SYSLOG_H
#[\Since('8.2')]
function closelog(): true
{
}