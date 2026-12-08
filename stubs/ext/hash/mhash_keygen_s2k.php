<?php 

#ifdef PHP_MHASH_BC
#[\Until('8.4')]
function mhash_keygen_s2k(int $algo, string $password, string $salt, int $length): string|false
{
}
#ifdef PHP_MHASH_BC
/**
 * @refcount 1
 */
#[\Deprecated(since: '8.1')]
#[\Since('8.4')]
function mhash_keygen_s2k(int $algo, string $password, string $salt, int $length): string|false
{
}