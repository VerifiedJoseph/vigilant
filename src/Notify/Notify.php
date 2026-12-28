<?php

declare(strict_types=1);

namespace Vigilant\Notify;

use Vigilant\Config;
use Vigilant\Feed;
use Vigilant\Request;
use Vigilant\Message;
use Vigilant\Logger;
use Vigilant\Exception\RequestException;

class Notify
{
    /** @var array<string, mixed> serviceConfig Service config */
    private array $serviceConfig;

    /** @var Payload Payload class instance */
    private Payload $payload;

    /** @var Config Config class instance */
    private Config $config;

    /** @var Request Request class instance */
    private Request $request;

    /** @var Logger Logger class instance */
    private Logger $logger;

    /**
     * @param Feed\Details $details Feed details
     * @param Config $config Config class instance
     * @param Logger $logger Logger class instance
     */
    public function __construct(Feed\Details $details, Config $config, Logger $logger)
    {
        $this->config = $config;
        $this->logger = $logger;

        $this->request = new Request($config->getUserAgent());
        $this->serviceConfig = (new ServiceConfig($config))->get($details);
        $this->payload = new Payload($this->serviceConfig, $this->config);
    }

    /**
     * Send messages
     * @param array<int, Message> $messages
     * @return array<int, string|null> Hashes Ids of successfully sent messages
     */
    public function send(array $messages): array
    {
        $hashes = [];

        foreach ($messages as $message) {
            try {
                $payload = $this->payload->get($message);

                $this->request->postJson(
                    $this->serviceConfig['server'],
                    $payload,
                    $this->createHeaders()
                );

                $hashes[] = $message->getId();

                $this->logger->info('Sent notification using ' . $this->config->getNotificationService());
            } catch (RequestException $err) {
                $this->logger->error($err->getMessage());
                $this->logger->info('Sending notification failed');
            }
        }

        return $hashes;
    }

    /**
     * Create request headers
     * @return array<mixed>
     */
    private function createHeaders(): array
    {
        return (array_key_exists('token', $this->serviceConfig) === true) ?
            ['Authorization' => 'Bearer ' . $this->serviceConfig['token']] : [];
    }
}
