<?php 

#if HAVE_STRPTIME
/* datetime.c */
#[\Until('8.4')]
function strptime(string $timestamp, string $format): array|false
{
}
#ifdef HAVE_STRPTIME
/* datetime.c */
/**
 * @return array<string, int|string>|false
 * @refcount 1
 */
#[\Deprecated(since: '8.2', message: 'use date_parse_from_format() (for locale-independent parsing), or IntlDateFormatter::parse() (for locale-dependent parsing) instead')]
#[\Since('8.4')]
function strptime(string $timestamp, string $format): array|false
{
}