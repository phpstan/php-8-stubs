<?php 

#ifdef PHP_ODBC_HAVE_FETCH_HASH
/** @param resource $statement */
#[\Until('8.4')]
function odbc_fetch_array($statement, int $row = -1): array|false
{
}
#ifdef PHP_ODBC_HAVE_FETCH_HASH
#[\Since('8.4')]
function odbc_fetch_array(\Odbc\Result $statement, ?int $row = null): array|false
{
}