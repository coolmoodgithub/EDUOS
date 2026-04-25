<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'EduOS',
    'env' => $_ENV['APP_ENV'] ?? 'local',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),
    'url' => $_ENV['APP_URL'] ?? 'http://localhost/eduos/public',
    'base' => $_ENV['APP_BASE'] ?? '/eduos/public',
];