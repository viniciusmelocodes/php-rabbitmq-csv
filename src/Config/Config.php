<?php

declare(strict_types=1);

namespace App\Config;

final class Config
{
    /** @var array<string, mixed> */
    private array $settings;

    public function __construct(string $configPath)
    {
        if (!is_file($configPath)) {
            throw new \RuntimeException(sprintf('Arquivo de configuração não encontrado em "%s".', $configPath));
        }

        /** @var array<string, mixed> $config */
        $config = require $configPath;

        if (!is_array($config)) {
            throw new \RuntimeException('O arquivo de configuração deve retornar um array.');
        }

        $this->settings = $config;
    }

    /**
     * @param string[] $keys
     * @return mixed
     */
    public function get(array $keys, mixed $default = null): mixed
    {
        $value = $this->settings;

        foreach ($keys as $key) {
            if (!is_array($value) || !array_key_exists($key, $value)) {
                return $default;
            }

            $value = $value[$key];
        }

        return $value;
    }
}
