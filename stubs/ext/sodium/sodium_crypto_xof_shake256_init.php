<?php 

#ifdef crypto_xof_shake128_STATEBYTES
#[\Since('8.6')]
function sodium_crypto_xof_shake256_init(?int $domain = null): \SodiumCryptoXofShake256State
{
}