<?php 

#ifdef PHP_MHASH_BC
#[\Until('8.4')]
function mhash_count(): int
{
}
#ifdef PHP_MHASH_BC
#[\Deprecated(since: '8.1')]
#[\Since('8.4')]
function mhash_count(): int
{
}