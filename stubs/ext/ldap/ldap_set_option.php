<?php 

#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
/**
 * @param resource|null $ldap
 * @param array|string|int|bool $value
 */
#[\Until('8.1')]
function ldap_set_option($ldap, int $option, $value): bool
{
}
#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
/** @param array|string|int|bool $value */
#[\Since('8.1')]
function ldap_set_option(?\LDAP\Connection $ldap, int $option, $value): bool
{
}