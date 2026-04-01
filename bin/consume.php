#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Config\Config;
use App\Rabbit\ConnectionFactory;
use App\Rabbit\Consumer;

require __DIR__ . '/../vendor/autoload.php';

$config = new Config(__DIR__ . '/../config/app.php');
$rabbitConfig = (array) $config->get(['rabbitmq'], []);
$queueName = (string) ($rabbitConfig['queue'] ?? 'planilha_modelo');

$connectionFactory = ConnectionFactory::fromArray($rabbitConfig);
$consumer = new Consumer($connectionFactory, $queueName);

printf("Consumindo mensagens da fila %s...%s", $queueName, PHP_EOL);

try {
    $consumer->consume(function (array $payload): void {
        echo str_repeat('-', 80) . PHP_EOL;
        echo 'Mensagem recebida em ' . date('Y-m-d H:i:s') . PHP_EOL;
        foreach ($payload as $key => $value) {
            printf("%-25s %s%s", $key . ':', $value, PHP_EOL);
        }
    });
} finally {
    $consumer->close();
}
