<?php 

#ifdef HAVE_AESGCM
function sodium_crypto_aead_aes256gcm_encrypt(string $message, string $additional_data, string $nonce, string $key): string
{
}