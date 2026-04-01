<?php

declare(strict_types=1);

namespace App\Csv;

final class CsvReader
{
    public function __construct(
        private readonly string $delimiter = ',',
        private readonly string $enclosure = '"',
        private readonly string $escape = '"'
    ) {
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function read(string $path): array
    {
        if (!is_file($path)) {
            throw new \RuntimeException(sprintf('Arquivo CSV não encontrado em "%s".', $path));
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new \RuntimeException(sprintf('Não foi possível abrir o arquivo CSV "%s".', $path));
        }

        try {
            $header = null;
            $rows = [];

            while (($data = fgetcsv($handle, 0, $this->delimiter, $this->enclosure, $this->escape)) !== false) {
                // Converter para UTF-8 se necess�rio
                $data = array_map(static function ($value) {
                    if ($value === null) {
                        return '';
                    }
                    $value = (string) $value;
                    if (!mb_check_encoding($value, 'UTF-8')) {
                        $value = mb_convert_encoding($value, 'UTF-8', 'auto');
                    }
                    return $value;
                }, $data);

                if ($header === null) {
                    $header = $this->normaliseHeader($data);
                    continue;
                }

                if ($this->isEmptyRow($data, $header)) {
                    continue;
                }

                $rows[] = $this->combineRow($header, $data);
            }
        } finally {
            fclose($handle);
        }

        return $rows;
    }

    /**
     * @param string[] $data
     * @return string[]
     */
    private function normaliseHeader(array $data): array
    {
        return array_map(static function ($item): string {
            $item = trim((string) ($item ?? ''));
            $item = mb_strtolower($item, 'UTF-8');
            $item = preg_replace('/[^a-z0-9_]/', '_', $item);

            return (string) preg_replace('/_+/', '_', $item);
        }, $data);
    }

    /**
     * @param string[] $header
     * @param string[] $data
     * @return array<string, string>
     */
    private function combineRow(array $header, array $data): array
    {
        $combined = [];

        foreach ($header as $index => $column) {
            $combined[$column] = $data[$index] ?? '';
        }

        return $combined;
    }

    /**
     * @param string[] $data
     * @param string[] $header
     */
    private function isEmptyRow(array $data, array $header): bool
    {
        $values = array_slice($data, 0, count($header));
        $values = array_map(static function ($value): string {
            return trim((string) ($value ?? ''));
        }, $values);

        return count(array_filter($values, static fn (string $value): bool => $value !== '')) === 0;
    }
}
