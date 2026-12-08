<?php 

#if defined(HAVE_SYMLINK) || defined(PHP_WIN32)
function symlink(string $target, string $link): bool
{
}