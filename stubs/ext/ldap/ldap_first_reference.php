<?php 

#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
/**
 * @param resource $ldap
 * @param resource $result
 * @return resource|false
 */
#[\Until('8.1')]
function ldap_first_reference($ldap, $result)
{
}
#if (LDAP_API_VERSION > 2000) || defined(HAVE_ORALDAP)
#[\Since('8.1')]
function ldap_first_reference(\LDAP\Connection $ldap, \LDAP\Result $result): \LDAP\ResultEntry|false
{
}