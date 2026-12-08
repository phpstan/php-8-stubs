<?php 

#ifdef crypto_xof_shake128_STATEBYTES
#[\Since('8.6')]
function sodium_crypto_xof_turboshake128_update(\SodiumCryptoXofTurboshake128State $state, string $message): void
{
}