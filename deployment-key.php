<?php
declare(strict_types=1);
// Temporary, public encryption key for the first Git deployment. This page
// never receives settings, accepts key material, or reads the database.
header('Cache-Control: no-store');
header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');
ini_set('display_errors','0');
if (($_SERVER['REQUEST_METHOD']??'') !== 'GET'
    || ($_SERVER['HTTP_HOST']??'') !== 'drguhanramasamy.com'
    || empty($_SERVER['HTTPS']) || $_SERVER['HTTPS']==='off'
    || is_file(__DIR__.'/.env') || realpath($_SERVER['DOCUMENT_ROOT']??'') !== __DIR__) {
    http_response_code(404);
    exit;
}
try {
    $path = dirname(__DIR__).'/.guhan-database.pem';
    if (is_link($path)) throw new RuntimeException();
    if (!file_exists($path)) {
        $previous = umask(0077);
        $fp = @fopen($path,'xb');
        umask($previous);
        if (!$fp) throw new RuntimeException();
        try {
            $key = openssl_pkey_new(['private_key_type'=>OPENSSL_KEYTYPE_RSA,'private_key_bits'=>3072]);
            if (!$key || !openssl_pkey_export($key,$pem) || fwrite($fp,$pem)!==strlen($pem)) throw new RuntimeException();
        } catch (Throwable $e) {
            unlink($path);
            throw $e;
        } finally {
            fclose($fp);
        }
    }
    if (!is_file($path) || (fileperms($path)&0077)) throw new RuntimeException();
    $private = openssl_pkey_get_private(file_get_contents($path));
    $details = openssl_pkey_get_details($private);
    if (!$details || $details['bits']<3072 || $details['type']!==OPENSSL_KEYTYPE_RSA) throw new RuntimeException();
    echo $details['key'];
} catch (Throwable) {
    http_response_code(503);
    echo 'Deployment key unavailable.';
}
