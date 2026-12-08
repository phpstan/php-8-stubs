<?php 

#ifdef PHP_WIN32
/* win32/codepage.c */
function sapi_windows_cp_set(int $codepage): bool
{
}