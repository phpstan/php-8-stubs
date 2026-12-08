<?php 

#if defined(PHP_WIN32) || HAVE_DNS_SEARCH_FUNC
/**
 * @param array $hosts
 * @param array $weights
 */
function dns_get_mx(string $hostname, &$hosts, &$weights = null): bool
{
}