<?php 

#if defined(PHP_WIN32) || HAVE_DNS_SEARCH_FUNC
/**
 * @param array $hosts
 * @param array $weights
 * @alias dns_get_mx
 */
function getmxrr(string $hostname, &$hosts, &$weights = null): bool
{
}