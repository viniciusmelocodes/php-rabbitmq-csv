#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Application\CsvToRabbitProcessor;
use App\Config\Config;
use App\Csv\CsvReader;
use App\Rabbit\ConnectionFactory;
use App\Rabbit\Publisher;

require __DIR__ . '/../vendor/autoload.php';

$config = new Config(__DIR__ . '/../config/app.php');

$csvPath = $argv[1] ?? (string) $config->get(['csv', 'path']);

$delimiter = (string) $config->get(['csv', 'delimiter'], ',');
$enclosure = (string) $config->get(['csv', 'enclosure'], '"');
$escape = (string) $config->get(['csv', 'escape'], '"');

$rabbitConfig = (array) $config->get(['rabbitmq'], []);
$queueName = (string) ($rabbitConfig['queue'] ?? 'planilha_modelo');
$exchange = (string) ($rabbitConfig['exchange'] ?? '');

$connectionFactory = ConnectionFactory::fromArray($rabbitConfig);
$publisher = new Publisher($connectionFactory, $queueName, $exchange);
$reader = new CsvReader($delimiter, $enclosure, $escape);
$processor = new CsvToRabbitProcessor($reader, $publisher);

try {
    $count = $processor->process($csvPath);
    printf("Foram enviados %d registros do arquivo %s para a fila %s.%s", $count, $csvPath, $queueName, PHP_EOL);
} finally {
    $publisher->close();
}
