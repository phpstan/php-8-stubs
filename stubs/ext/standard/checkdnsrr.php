<?php 

#if defined(PHP_WIN32) || HAVE_DNS_SEARCH_FUNC
/** @alias dns_check_record */
function checkdnsrr(string $hostname, string $type = "MX"): bool
{
}