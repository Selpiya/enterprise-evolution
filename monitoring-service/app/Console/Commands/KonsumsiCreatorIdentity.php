<?php

namespace App\Console\Commands;

use App\Services\SimpanCreatorIdentityDariEvent;
use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use InvalidArgumentException;
use JsonException;
use Throwable;

class KonsumsiCreatorIdentity extends Command
{
    protected $signature = 'monitoring:konsumsi-creator-identity';

    protected $description = 'Mengonsumsi event identity Creator dari RabbitMQ';

    public function handle(
        SimpanCreatorIdentityDariEvent $penyimpan
    ): int {
        $connection = new AMQPStreamConnection(
            env('RABBITMQ_HOST', 'host.docker.internal'),
            (int) env('RABBITMQ_PORT', 5672),
            env('RABBITMQ_USER'),
            env('RABBITMQ_PASSWORD'),
            env('RABBITMQ_VHOST', '/'),
        );

        $channel = $connection->channel();

        $exchange = 'affiliate.events';

        $queue = env(
            'RABBITMQ_IDENTITY_QUEUE',
            'monitoring.creator-identities'
        );

        $routingKey = 'affiliate.creator.identity.registered';

        $channel->exchange_declare(
            $exchange,
            'topic',
            false,
            true,
            false
        );

        $channel->queue_declare(
            $queue,
            false,
            true,
            false,
            false
        );

        $channel->queue_bind(
            $queue,
            $exchange,
            $routingKey
        );

        $channel->basic_qos(
            null,
            1,
            null
        );

        $this->info(
            "Menunggu event Creator di queue {$queue}. Tekan Ctrl+C untuk berhenti."
        );

        $callback = function (AMQPMessage $message) use ($penyimpan): void {
            try {
                $data = json_decode(
                    $message->getBody(),
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );

                if (!is_array($data)) {
                    throw new InvalidArgumentException(
                        'Payload harus berupa JSON object.'
                    );
                }

                $mapping = $penyimpan->handle($data);

                $message->ack();

                $this->info(
                    "Identity Creator tersimpan: {$mapping->creator_id}"
                );

            } catch (JsonException | InvalidArgumentException $e) {
                $this->error(
                    'Event Creator tidak valid: ' . $e->getMessage()
                );

                $message->nack(false, false);

            } catch (Throwable $e) {
                $this->error(
                    'Gagal menyimpan identity Creator: ' . $e->getMessage()
                );

                $message->nack(false, true);
            }
        };

        $channel->basic_consume(
            $queue,
            '',
            false,
            false,
            false,
            false,
            $callback
        );

        while ($channel->is_consuming()) {
            $channel->wait();
        }

        $channel->close();
        $connection->close();

        return self::SUCCESS;
    }
}
