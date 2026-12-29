<?php

declare(strict_types=1);

namespace Vigilant;

use Vigilant\Feed\Feed;
use Vigilant\Exception\AppException;
use Vigilant\Exception\FeedsException;
use Symfony\Component\Yaml\Yaml;
use Symfony\Component\Yaml\Exception\ParseException;

final class Feeds
{
    /**
     * @var Config
     */
    private Config $config;

    /**
     * @var Logger
     */
    private Logger $logger;

    /**
     * @var array<int, Feed> $feeds Feed class for each feeds.yaml entry
     */
    private array $feeds = [];

    /**
     * @param Config $config Config class instance
     * @param Logger $logger Logger class instance
     */
    public function __construct(Config $config, Logger $logger)
    {
        $this->config = $config;
        $this->logger = $logger;

        try {
            $feeds = $this->load($this->config->getFeedsPath());
            $this->validate($feeds);
        } catch (FeedsException $err) {
            throw new AppException($err->getMessage());
        }
    }

    /**
     * Get Feed class of each feed in the YAML file.
     *
     * @return array<int, Feed>
     */
    public function get(): array
    {
        return $this->feeds;
    }

    /**
     * Load feeds file
     *
     * @param string $path Feeds filepath
     * @return array<mixed>
     *
     * @throws FeedsException if file could not be read or the YAML is not valid.
     */
    private function load(string $path): array
    {
        try {
            $this->logger->debug(sprintf('Loading feeds.yaml (%s)', $path));

            $data = Yaml::parseFile($path);

            if (is_array($data) === false) {
                throw new FeedsException('No feeds in feeds.yaml');
            }

            return $data;
        } catch (ParseException $err) {
            throw new FeedsException($err->getMessage());
        }
    }

    /**
     * Validate contents of feeds.yaml
     *
     * @param array<mixed> $feeds
     * @throws FeedsException if not feeds in feeds.yaml
     * @throws FeedsException if a duplicate feed URL is found
     */
    private function validate(array $feeds): void
    {
        $this->logger->debug('Validating feeds.yaml');

        if (array_key_exists('feeds', $feeds) === false || is_array($feeds['feeds']) === false) {
            throw new FeedsException('No feeds in feeds.yaml');
        }

        $feedHashes = [];
        foreach ($feeds['feeds'] as $entry) {
            $feed = new Feed($entry, $this->config, $this->logger);
            $hash = $feed->details->getHash();

            if (in_array($hash, $feedHashes) === true) {
                throw new FeedsException(sprintf(
                    'Duplicate feed URL: %s (%s)',
                    $feed->details->getUrl(),
                    $feed->details->getName()
                ));
            }

            $feedHashes[] = $hash;
            $this->feeds[] = $feed;
        }
    }
}
