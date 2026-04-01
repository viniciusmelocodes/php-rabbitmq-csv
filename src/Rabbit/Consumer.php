<?php

declare(strict_types=1);

namespace App\Rabbit;

use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class Consumer
{
    private readonly AMQPStreamConnection $connection;
    private readonly AMQPChannel $channel;

    public function __construct(ConnectionFactory $connectionFactory, private readonly string $queueName)
    {
        $this->connection = $connectionFactory->createConnection();
        $this->channel = $this->connection->channel();
        $this->channel->queue_declare($this->queueName, false, true, false, false);
    }

    /**
     * @param callable(array<string, mixed>): void $onMessage
     */
    public function consume(callable $onMessage): void
    {
        $this->channel->basic_consume(
            queue: $this->queueName,
            consumer_tag: '',
            no_local: false,
            no_ack: false,
            exclusive: false,
            nowait: false,
            callback: function (AMQPMessage $message) use ($onMessage): void {
                try {
                    /** @var array<string, mixed> $payload */
                    $payload = json_decode($message->getBody(), true, 512, JSON_THROW_ON_ERROR);
                    $onMessage($payload);
                    $this->channel->basic_ack($message->getDeliveryTag());
                } catch (\Throwable $exception) {
                    $this->channel->basic_nack($message->getDeliveryTag(), false, false);
                    fwrite(STDERR, sprintf("Falha ao processar mensagem: %s\n", $exception->getMessage()));
                }
            }
        );

        while ($this->channel->is_consuming()) {
            $this->channel->wait();
        }
    }

    public function close(): void
    {
        $this->channel->close();
        $this->connection->close();
    }
}
