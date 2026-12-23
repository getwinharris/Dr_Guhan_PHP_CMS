<?php
declare(strict_types=1);
namespace App\Services;

/** Read a fixed deployment file only. No request can choose the envelope or key. */
final class DeploymentDatabase
{
    private static array $cache = [];

    public static function open(string $sealed, string $path): ?array
    {
        if (isset(self::$cache[$path][$sealed])) return self::$cache[$path][$sealed];
        if (strlen($sealed)!==512 || is_link($path) || !is_file($path) || !is_readable($path)
            || (fileperms($path)&0077)!==0) return null;
        $bytes=base64_decode($sealed,true);
        if ($bytes===false || strlen($bytes)!==384) return null;
        $key=@openssl_pkey_get_private((string)@file_get_contents($path));
        if (!$key || !@openssl_private_decrypt($bytes,$plain,$key,OPENSSL_PKCS1_OAEP_PADDING)) return null;
        $fields=json_decode($plain,true);
        if (!is_array($fields) || array_keys($fields)!==['dbname','user','pass','remote_pass']) return null;
        foreach ($fields as $value) if (!is_string($value) || trim($value)==='') return null;
        if (strlen($fields['remote_pass'])<32 || hash_equals($fields['pass'],$fields['remote_pass'])) return null;
        return self::$cache[$path][$sealed]=$fields;
    }
}
