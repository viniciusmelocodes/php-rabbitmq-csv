<?php

declare(strict_types=1);

namespace App\Rabbit;

use PhpAmqpLib\Connection\AMQPStreamConnection;

final class ConnectionFactory
{
    public function __construct(
        private readonly string $host,
        private readonly int $port,
        private readonly string $user,
        private readonly string $password,
        private readonly string $vhost
    ) {
    }

    public static function fromArray(array $config): self
    {
        return new self(
            host: (string) ($config['host'] ?? '127.0.0.1'),
            port: (int) ($config['port'] ?? 5672),
            user: (string) ($config['user'] ?? 'guest'),
            password: (string) ($config['password'] ?? 'guest'),
            vhost: (string) ($config['vhost'] ?? '/')
        );
    }

    public function createConnection(): AMQPStreamConnection
    {
        return new AMQPStreamConnection(
            host: $this->host,
            port: $this->port,
            user: $this->user,
            password: $this->password,
            vhost: $this->vhost
        );
    }
}
