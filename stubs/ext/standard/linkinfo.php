<?php 

#if defined(HAVE_SYMLINK) || defined(PHP_WIN32)
function linkinfo(string $path): int|false
{
}