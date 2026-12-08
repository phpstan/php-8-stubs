<?php 

#ifdef crypto_kem_PUBLICKEYBYTES
#[\Since('8.6')]
function sodium_crypto_kem_dec(string $ciphertext, #[\SensitiveParameter] string $secret_key): string
{
}