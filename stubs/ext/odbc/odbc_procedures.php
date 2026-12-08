<?php 

#if !defined(HAVE_SOLID) && !defined(HAVE_SOLID_30) && !defined(HAVE_SOLID_35)
/**
 * @param resource $odbc
 * @return resource|false
 */
#[\Until('8.4')]
function odbc_procedures($odbc, ?string $catalog = null, ?string $schema = null, ?string $procedure = null)
{
}
#if !defined(HAVE_SOLID) && !defined(HAVE_SOLID_30) && !defined(HAVE_SOLID_35)
#[\Since('8.4')]
function odbc_procedures(\Odbc\Connection $odbc, ?string $catalog = null, ?string $schema = null, ?string $procedure = null): \Odbc\Result|false
{
}