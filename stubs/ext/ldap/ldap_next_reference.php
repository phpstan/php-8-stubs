<?php 

#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
/**
 * @param resource $ldap
 * @param resource $entry
 * @return resource|false
 */
#[\Until('8.1')]
function ldap_next_reference($ldap, $entry)
{
}
#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
#[\Since('8.1')]
function ldap_next_reference(\LDAP\Connection $ldap, \LDAP\ResultEntry $entry): \LDAP\ResultEntry|false
{
}