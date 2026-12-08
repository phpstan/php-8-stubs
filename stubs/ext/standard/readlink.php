<?php 

#if defined(HAVE_SYMLINK) || defined(PHP_WIN32)
/* link.c */
function readlink(string $path): string|false
{
}