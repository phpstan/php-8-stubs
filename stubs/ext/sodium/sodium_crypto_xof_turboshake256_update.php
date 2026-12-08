<?php 

#ifdef crypto_xof_shake128_STATEBYTES
#[\Since('8.6')]
function sodium_crypto_xof_turboshake256_update(\SodiumCryptoXofTurboshake256State $state, string $message): void
{
}