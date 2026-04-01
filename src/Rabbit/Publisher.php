<?php

declare(strict_types=1);

namespace App\Rabbit;

use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class Publisher
{
    private readonly AMQPStreamConnection $connection;
    private readonly AMQPChannel $channel;

    public function __construct(ConnectionFactory $connectionFactory, private readonly string $queueName, private readonly string $exchange = '')
    {
        $this->connection = $connectionFactory->createConnection();
        $this->channel = $this->connection->channel();
        $this->channel->queue_declare($this->queueName, false, true, false, false);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function publish(array $payload): void
    {
        // Garantir que todos os valores sejam strings válidas em UTF-8
        $payload = array_map(static function ($value) {
            if (is_string($value)) {
                // Verificar e corrigir encoding UTF-8
                if (!mb_check_encoding($value, 'UTF-8')) {
                    $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
                }
            }
            return $value;
        }, $payload);

        $json = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $message = new AMQPMessage($json, [
            'content_type' => 'application/json',
            'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
        ]);

        $this->channel->basic_publish($message, $this->exchange, $this->queueName);
    }

    public function close(): void
    {
        $this->channel->close();
        $this->connection->close();
    }
}
