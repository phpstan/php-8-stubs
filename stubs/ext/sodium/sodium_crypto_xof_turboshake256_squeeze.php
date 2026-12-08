<?php 

#ifdef crypto_xof_shake128_STATEBYTES
#[\Since('8.6')]
function sodium_crypto_xof_turboshake256_squeeze(\SodiumCryptoXofTurboshake256State $state, int $length): string
{
}