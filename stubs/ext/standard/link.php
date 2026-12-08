<?php 

#if defined(HAVE_SYMLINK) || defined(PHP_WIN32)
function link(string $target, string $link): bool
{
}