<?php 

#if defined(PHP_WIN32) || HAVE_GETIFADDRS || defined(__PASE__)
/* net.c */
function net_get_interfaces(): array|false
{
}