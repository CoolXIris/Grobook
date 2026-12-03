<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RuntimeException;

class GenerateWebPushKeys extends Command
{
    protected $signature = 'webpush:generate-keys';

    protected $description = 'Generate VAPID keys for browser push notifications';

    public function handle(): int
    {
        $keys = $this->createVapidKeys();

        $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
        $this->info('Simpan kedua nilai ini di environment server, jangan commit private key.');

        return self::SUCCESS;
    }

    /** @return array{publicKey: string, privateKey: string} */
    private function createVapidKeys(): array
    {
        $configuredPath = getenv('OPENSSL_CONF');
        $phpDirectory = dirname(PHP_BINARY);
        $candidates = [
            $configuredPath,
            $phpDirectory.DIRECTORY_SEPARATOR.'extras'.DIRECTORY_SEPARATOR.'ssl'.DIRECTORY_SEPARATOR.'openssl.cnf',
            $phpDirectory.DIRECTORY_SEPARATOR.'extras'.DIRECTORY_SEPARATOR.'openssl'.DIRECTORY_SEPARATOR.'openssl.cnf',
        ];
        $configPath = null;

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && is_file($candidate)) {
                $configPath = $candidate;
                break;
            }
        }

        $options = [
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ];
        $tempConfigPath = null;
        if ($configPath !== null) {
            // OpenSSL reads the process environment during PHP startup, so pass
            // the config explicitly when the compiled-in Windows path is absent.
            $options['config'] = $configPath;
        } else {
            $tempConfigPath = tempnam(sys_get_temp_dir(), 'openssl-');
            if ($tempConfigPath !== false) {
                file_put_contents($tempConfigPath, "[req]\ndefault_bits = 2048\n");
                $options['config'] = $tempConfigPath;
            }
        }

        try {
            $key = openssl_pkey_new($options);
        } finally {
            if (is_string($tempConfigPath)) {
                @unlink($tempConfigPath);
            }
        }
        if ($key === false) {
            $errors = [];
            while (($error = openssl_error_string()) !== false) {
                $errors[] = $error;
            }

            throw new RuntimeException('OpenSSL could not create a P-256 key. '.implode(' ', $errors));
        }

        $details = openssl_pkey_get_details($key);
        if ($details === false || ! isset($details['ec']['x'], $details['ec']['y'], $details['ec']['d'])) {
            throw new RuntimeException('OpenSSL did not return the P-256 key parameters.');
        }

        $publicKey = "\x04"
            .str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT)
            .str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $privateKey = str_pad($details['ec']['d'], 32, "\x00", STR_PAD_LEFT);

        return [
            'publicKey' => $this->base64UrlEncode($publicKey),
            'privateKey' => $this->base64UrlEncode($privateKey),
        ];
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
