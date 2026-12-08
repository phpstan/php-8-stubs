<?php 

#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
/**
 * @param resource $ldap
 * @param resource $result
 */
#[\Until('8.1')]
function ldap_count_references($ldap, $result): int
{
}
#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
#[\Since('8.1')]
function ldap_count_references(\LDAP\Connection $ldap, \LDAP\Result $result): int
{
}