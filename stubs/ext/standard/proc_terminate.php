<?php 

#ifdef PHP_CAN_SUPPORT_PROC_OPEN
/** @param resource $process */
function proc_terminate($process, int $signal = 15): bool
{
}