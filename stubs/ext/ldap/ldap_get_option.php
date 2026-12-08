<?php 

#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
/**
 * @param resource $ldap
 * @param array|string|int $value
 */
#[\Until('8.1')]
function ldap_get_option($ldap, int $option, &$value = null): bool
{
}
#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
/** @param array|string|int $value */
#[\Since('8.1')]
#[\Until('8.5')]
function ldap_get_option(\LDAP\Connection $ldap, int $option, &$value = null): bool
{
}
#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
/** @param array|string|int $value */
#[\Since('8.5')]
function ldap_get_option(?\LDAP\Connection $ldap, int $option, &$value = null): bool
{
}