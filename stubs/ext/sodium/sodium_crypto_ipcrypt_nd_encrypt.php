<?php 

#ifdef crypto_ipcrypt_KEYBYTES
#[\Since('8.6')]
function sodium_crypto_ipcrypt_nd_encrypt(string $ip, #[\SensitiveParameter] string $key): string
{
}