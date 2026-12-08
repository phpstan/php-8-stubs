<?php 

#ifdef crypto_ipcrypt_KEYBYTES
#[\Since('8.6')]
function sodium_crypto_ipcrypt_pfx_decrypt(string $encrypted_ip, #[\SensitiveParameter] string $key): string
{
}