<?php
$envPath = app_path('.env');
$fileEnv = is_readable($envPath) ? (parse_ini_file($envPath) ?: []) : [];
$envValue = static function (string $key, string $default = '') use ($fileEnv): string {
    $runtime = $_SERVER[$key] ?? $_ENV[$key] ?? getenv($key);
    if ($runtime !== false && $runtime !== null && $runtime !== '') return (string)$runtime;
    return (string)($fileEnv[$key] ?? $default);
};
$appUrl = rtrim($envValue('APP_URL'), '/') ?: 'http://localhost';
// Only the host can open the committed envelope. Never accept ciphertext
// as a bridge password. Local clients use ignored configuration or process values.
$database = ['dbname'=>$envValue('BAPX_MYSQL_DB'),'user'=>$envValue('BAPX_MYSQL_USER'),'pass'=>$envValue('BAPX_MYSQL_PASS')];
$sealed = $envValue('BAPX_SEALED_DATABASE');
if ($sealed!=='' && $database['pass']==='' && $appUrl==='https://drguhanramasamy.com') {
    require_once app_path('app/Services/DeploymentDatabase.php');
    $database=\App\Services\DeploymentDatabase::open($sealed,dirname(app_path()).'/.guhan-database.pem') ?? $database;
}
// A Guhan deployment must never authenticate HTTP requests with the SQL secret.
// Legacy exports retain their original contract until explicitly configured.
$guhan = $appUrl==='https://drguhanramasamy.com';
$bridge = $envValue('BAPX_REMOTE_DB_PASSWORD',$database['remote_pass']??($guhan?'':$database['pass']));
if ($guhan && (strlen($bridge)<32 || hash_equals($database['pass'],$bridge))) $bridge='';
unset($database['remote_pass']);
return $database + [
    'remote_pass' => $bridge,
    'app_url' => $appUrl,
    'mode' => $envValue('BAPX_DB_MODE', 'auto'),
    'host' => $envValue('BAPX_MYSQL_HOST'),
    'port' => $envValue('BAPX_MYSQL_PORT', '3306'),
    // Lowercase '/remotedb'. The live host serves this path case-sensitively and 404s on
    // A wrong-case endpoint variant must fail loudly; transport and response failures are never converted
    // into an empty collection that could be mistaken for valid production data.
    'remote_url' => $envValue('BAPX_REMOTE_DB_URL', $appUrl . '/remotedb'),
];
