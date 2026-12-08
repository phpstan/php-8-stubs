<?php 

#ifdef crypto_kem_PUBLICKEYBYTES
#[\Since('8.6')]
function sodium_crypto_kem_seed_keypair(#[\SensitiveParameter] string $seed): string
{
}