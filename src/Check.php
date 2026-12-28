<?php

declare(strict_types=1);

namespace Vigilant;

use DateTime;
use DateTimeZone;
use Vigilant\Config;
use Vigilant\Exception\RequestException;

final class Check
{
    /** @var Feed\Details $details Feed details (name, url, interval and hash) */
    private Feed\Details $details;

    /** @var Request Request class instance */
    private Request $request;

    /** @var Config Config class instance */
    private Config $config;

    /** @var Logger Logger class instance */
    private Logger $logger;

    /** @var Cache $cache Cache class instance */
    private Cache $cache;

    /** @var bool $checkError Check error status */
    private bool $checkError = false;

    /** @var array<int, Message> $messages */
    private array $messages = [];

    /**
     * @param Feed\Details $details Feed details
     * @param Config $config Config class instance
     * @param Request $request Fetch class instance
     * @param Logger $logger Logger class instance
     */
    public function __construct(Feed\Details $details, Request $request, Config $config, Logger $logger)
    {
        $this->details = $details;
        $this->request = $request;
        $this->config = $config;
        $this->logger = $logger;

        $this->cache = new Cache(
            $this->details->getHash(),
            $this->config
        );
    }

    /**
     * Returns boolean indicating if a check is due
     * @return bool
     */
    public function isDue(): bool
    {
        $diff = time() - $this->cache->getLastCheck();

        if ($diff >= $this->details->getInterval()) {
            return true;
        }

        return false;
    }

    /**
     * Returns messages created when checking feeds
     * @return array<int, Message>
     */
    public function getMessages(): array
    {
        return $this->messages;
    }

    /**
     * Returns next check date
     * @param string $format Format accepted by date()
     * @return string
     */
    public function getNextCheckDate(string $format = 'Y-m-d H:i:s'): string
    {
        $date = new DateTime();
        $date->setTimestamp($this->cache->getNextCheck());
        $date->setTimezone(new DateTimeZone($this->config->getTimezone()));

        return $date->format($format);
    }

    public function check(): void
    {
        $timestamp = time();

        try {
            $this->logger->info(sprintf(
                'Checking...%s (%s)',
                $this->details->getName(),
                $this->details->getUrl()
            ));

            $result = $this->request->getFeed(
                $this->details->getUrl(),
                $this->details->getUserAgent()
            );

            $this->process($result);
            $this->cache->resetErrorCount();
        } catch (RequestException $err) {
            $this->logger->error($err->getMessage());

            $this->checkError = true;
            $this->cache->increaseErrorCount();

            if ($this->cache->getErrorCount() >= 4) {
                $this->messages[] = new Message(
                    null,
                    '[Vigilant] Error when fetching ' . $this->details->getName(),
                    $err->getMessage()
                );

                $this->cache->resetErrorCount();
            }
        } finally {
            if ($this->checkError === false) {
                $this->cache->resetErrorCount();

                if ($this->cache->isFirstCheck() === true) {
                    $this->cache->setFirstCheck($timestamp);
                    $this->cache->setFeedUrl($this->details->getUrl());
                }
            }

            $this->cache->updateNextCheck($timestamp, $this->details->getInterval());
            $this->cache->setLastCheck($timestamp);
            $this->cache->save();
        }
    }

    /**
     * Cache item hash IDs of successfully sent messages
     * @param array<int, null|string> $hashes
     */
    public function cacheHashes(array $hashes): void
    {
        foreach ($hashes as $hash) {
            if ($hash === null) {
                continue;
            }

            $this->cache->addItem($hash);
        }

        $this->cache->save();
    }

    /**
     * Process fetched feed
     *
     * @param \FeedIo\Reader\Result $result
     */
    private function process(\FeedIo\Reader\Result $result): void
    {
        $newItems = 0;

        foreach ($result->getFeed() as $item) {
            $hash = sha1($item->getLink());

            if ($this->cache->hasItem($hash) === false) {
                $newItems += 1;

                $title = html_entity_decode($this->details->getTitleOverride() ?? $item->getTitle());
                $body = strip_tags(html_entity_decode($item->getContent() ?? $item->getSummary() ?? ''));

                $this->logger->info(sprintf('Found...%s (%s)', $title, $hash));

                if ($this->cache->isFirstCheck() === false) {
                    $this->messages[] = new Message(
                        $hash,
                        $title,
                        $body,
                        $item->getLink(),
                        $this->details->getTitlePrefix(),
                        $this->details->getTruncateStatus(),
                        $this->details->getTruncateLength()
                    );
                }

                if ($this->cache->isFirstCheck() === true) {
                    $this->cache->addItem($hash);
                }
            }
        }

        $this->logger->info(sprintf('Found %s new item(s).', $newItems));

        if ($newItems > 0 && $this->cache->isFirstCheck() === true) {
            $this->logger->info('First feed check, not sending notifications for found items.');
        }
    }
}
