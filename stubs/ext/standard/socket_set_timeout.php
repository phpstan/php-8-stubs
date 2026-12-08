<?php 

#if HAVE_SYS_TIME_H || defined(PHP_WIN32)
/**
 * @param resource $stream
 * @alias stream_set_timeout
 */
#[\Until('8.5')]
function socket_set_timeout($stream, int $seconds, int $microseconds = 0): bool
{
}
#if (defined(HAVE_SYS_TIME_H) || defined(PHP_WIN32))
/**
 * @param resource $stream
 * @alias stream_set_timeout
 */
#[\Deprecated(since: '8.5', message: "use stream_set_timeout() instead")]
#[\Since('8.5')]
function socket_set_timeout($stream, int $seconds, int $microseconds = 0): bool
{
}