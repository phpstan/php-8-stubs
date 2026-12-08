<?php 

#ifdef PHP_CAN_SUPPORT_PROC_OPEN
/* proc_open.c */
/**
 * @param array $pipes
 * @return resource|false
 */
function proc_open(array|string $command, array $descriptor_spec, &$pipes, ?string $cwd = null, ?array $env_vars = null, ?array $options = null)
{
}