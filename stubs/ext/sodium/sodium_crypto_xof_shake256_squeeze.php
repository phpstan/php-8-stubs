<?php 

#ifdef crypto_xof_shake128_STATEBYTES
#[\Since('8.6')]
function sodium_crypto_xof_shake256_squeeze(\SodiumCryptoXofShake256State $state, int $length): string
{
}