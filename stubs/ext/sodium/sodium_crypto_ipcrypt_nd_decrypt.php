<?php 

#ifdef crypto_ipcrypt_KEYBYTES
#[\Since('8.6')]
function sodium_crypto_ipcrypt_nd_decrypt(string $ciphertext_hex, #[\SensitiveParameter] string $key): string
{
}