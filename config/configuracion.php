<?php
declare(strict_types=1);

return [
    'supabase_url' => getenv('SUPABASE_URL') ?: '',
    'clave_publica' => getenv('SUPABASE_PUBLISHABLE_KEY') ?: '',
    'zona_horaria' => getenv('APP_TIMEZONE') ?: 'Europe/Madrid',
];
