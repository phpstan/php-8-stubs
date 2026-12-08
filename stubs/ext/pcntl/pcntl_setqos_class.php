<?php 

#ifdef HAVE_PTHREAD_SET_QOS_CLASS_SELF_NP
#[\Since('8.4')]
function pcntl_setqos_class(\Pcntl\QosClass $qos_class = Pcntl\QosClass::Default): void
{
}