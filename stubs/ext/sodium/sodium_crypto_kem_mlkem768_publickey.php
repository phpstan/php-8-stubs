<?php 

#ifdef crypto_kem_mlkem768_PUBLICKEYBYTES
#[\Since('8.6')]
function sodium_crypto_kem_mlkem768_publickey(#[\SensitiveParameter] string $key_pair): string
{
}