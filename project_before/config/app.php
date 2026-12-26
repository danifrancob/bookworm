<?php
declare(strict_types=1);

$localConfigurationFile = __DIR__ . '/local.php';
$localConfiguration = is_file($localConfigurationFile) ? require $localConfigurationFile : [];
$supabaseApiKey = (string) (
    getenv('SUPABASE_SECRET_KEY')
    ?: getenv('SUPABASE_SERVICE_ROLE_KEY')
    ?: ($localConfiguration['supabase_secret_key'] ?? $localConfiguration['supabase_service_role_key'] ?? '')
);

return [
    'data_provider' => (string) (getenv('BOOKWORM_DATA_PROVIDER') ?: ($localConfiguration['data_provider'] ?? ($supabaseApiKey !== '' ? 'supabase' : 'session'))),
    'supabase_url' => rtrim((string) (getenv('SUPABASE_URL') ?: ($localConfiguration['supabase_url'] ?? 'https://icgqpkkkxzigmqzqcfks.supabase.co')), '/'),
    'supabase_api_key' => $supabaseApiKey,
    'session_name' => 'bookworm_session',
    'session_secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
];
