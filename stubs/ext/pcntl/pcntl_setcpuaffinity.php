<?php 

#ifdef HAVE_SCHED_SETAFFINITY
#[\Since('8.4')]
function pcntl_setcpuaffinity(?int $process_id = null, array $cpu_ids = []): bool
{
}