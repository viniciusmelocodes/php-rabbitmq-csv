<?php

declare(strict_types=1);

namespace App\Application;

use App\Csv\CsvReader;
use App\Rabbit\Publisher;

final class CsvToRabbitProcessor
{
    public function __construct(
        private readonly CsvReader $csvReader,
        private readonly Publisher $publisher,
    ) {
    }

    public function process(string $path): int
    {
        $rows = $this->csvReader->read($path);
        $count = 0;

        foreach ($rows as $row) {
            $this->publisher->publish($row);
            ++$count;
        }

        return $count;
    }
}
