<?php

return [
    'rabbitmq' => [
        'host' => $_ENV['RABBITMQ_HOST'] ?? getenv('RABBITMQ_HOST') ?: '127.0.0.1',
        'port' => (int) ($_ENV['RABBITMQ_PORT'] ?? getenv('RABBITMQ_PORT') ?: 5672),
        'user' => $_ENV['RABBITMQ_USER'] ?? getenv('RABBITMQ_USER') ?: 'guest',
        'password' => $_ENV['RABBITMQ_PASSWORD'] ?? getenv('RABBITMQ_PASSWORD') ?: 'guest',
        'vhost' => $_ENV['RABBITMQ_VHOST'] ?? getenv('RABBITMQ_VHOST') ?: '/',
        'queue' => $_ENV['RABBITMQ_QUEUE'] ?? getenv('RABBITMQ_QUEUE') ?: 'planilha_modelo',
        'exchange' => $_ENV['RABBITMQ_EXCHANGE'] ?? getenv('RABBITMQ_EXCHANGE') ?: '',
    ],
    'csv' => [
        'path' => $_ENV['PLANILHA_MODELO_PATH'] ?? getenv('PLANILHA_MODELO_PATH') ?: '/home/vinicius/Downloads/planilha_modelo.csv',
        'delimiter' => $_ENV['PLANILHA_MODELO_DELIMITER'] ?? getenv('PLANILHA_MODELO_DELIMITER') ?: ',',
        'enclosure' => $_ENV['PLANILHA_MODELO_ENCLOSURE'] ?? getenv('PLANILHA_MODELO_ENCLOSURE') ?: '"',
        'escape' => $_ENV['PLANILHA_MODELO_ESCAPE'] ?? getenv('PLANILHA_MODELO_ESCAPE') ?: '"',
    ],
];
