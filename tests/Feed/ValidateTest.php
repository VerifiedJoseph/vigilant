<?php

declare(strict_types=1);

namespace Tests\Feed;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Vigilant\Config;
use Vigilant\Feed\Validate;
use Vigilant\Exception\FeedsException;
use Symfony\Component\Yaml\Yaml;

#[CoversClass(Validate::class)]
#[UsesClass(FeedsException::class)]
#[UsesClass(\Vigilant\Helper\Time::class)]
class ValidateTest extends TestCase
{
    /**
     * @var int $minCheckInterval Minimum feed check interval in seconds
     */
    private static int $minCheckInterval = 300;

    /**
     * @return array<int, mixed>
     */
    public static function invalidFeedDataProvider(): array
    {
        $data = [];
        $yaml = Yaml::parse(self::loadSample('feeds-invalid.yaml'));

        foreach ($yaml['feeds'] as $key => $item) {
            $data[$key] = [
                $item['data'], $item['exception']
            ];
        }

        return $data;
    }

    /**
     * @return array<int, mixed>
     */
    public static function validFeedDataProvider(): array
    {
        $data = [];
        $yaml = Yaml::parse(self::loadSample('feeds.yaml'));

        foreach ($yaml['feeds'] as $key => $item) {
            $data[$key] = [$item];
        }

        return  $data;
    }

    /**
     * Test valid feed entries
     *
     * @param array<string, mixed> $data Feed entry data
     */
    #[DataProvider('validFeedDataProvider')]
    public function testValidEntries(array $data): void
    {
        $config = self::createStub(Config::class);
        $config->method('getMinCheckInterval')->willReturn(self::$minCheckInterval);

        $validate = new Validate($data, $config);
        $this->assertEquals($data, $validate->get());
    }

    /**
     * Test invalid feed entries
     *
     * @param array<string, mixed> $data Feed entry data
     * @param string $exception Exception message
     */
    #[DataProvider('invalidFeedDataProvider')]
    public function testInvalidFeedEntry(array $data, string $exception): void
    {
        $config = self::createStub(Config::class);
        $config->method('getMinCheckInterval')->willReturn(self::$minCheckInterval);

        $this->expectException(FeedsException::class);
        $this->expectExceptionMessage($exception);

        new Validate($data, $config);
    }

    /**
     * Test 'Malformed feed entry' FeedsException
     */
    public function testMalformedFeedEntryFeedsException(): void
    {
        $config = self::createStub(Config::class);
        $config->method('getMinCheckInterval')->willReturn(self::$minCheckInterval);

        $this->expectException(FeedsException::class);
        $this->expectExceptionMessage('Malformed feed entry in feeds.yaml');

        new Validate('', $config);
    }

    /**
     * Test `crossOriginToken()` with different gotify Url and global auth token
     */
    public function testCrossOriginTokenWithDifferentGotifyUrl(): void
    {
        $config = self::createStub(Config::class);
        $config->method('getMinCheckInterval')->willReturn(self::$minCheckInterval);
        $config->method('getNotificationService')->willReturn('gotify');
        $config->method('getGotifyUrl')->willReturn('https://gotify.example.com');
        $config->method('getGotifyToken')->willReturn('7ZHeHM3awd45rn9W');

        $this->expectException(FeedsException::class);
        $this->expectExceptionMessage(
            'Override gotify_url with a different server URL than global config needs own gotify_token'
        );

        $feed = [
            'name' => 'Hello World',
            'url' => 'https://example.com/feed',
            'interval' => 300,
            'gotify_url' => 'https://gotify.example.net',
        ];

        new Validate($feed, $config);
    }

    /**
     * Test `crossOriginToken()` with different ntfy Url and global auth token
     */
    public function testCrossOriginWithDifferentNtfyUrlAndGlobalToken(): void
    {
        $config = self::createStub(Config::class);
        $config->method('getMinCheckInterval')->willReturn(self::$minCheckInterval);
        $config->method('getNotificationService')->willReturn('ntfy');
        $config->method('getNtfyUrl')->willReturn('https://ntfy.example.com');
        $config->method('getNtfyToken')->willReturn('7ZHeHM3awd45rn9W');

        $this->expectException(FeedsException::class);
        $this->expectExceptionMessage(
            'Override ntfy_url with a different server URL than global config needs own ntfy_token'
        );

        $feed = [
            'name' => 'Hello World',
            'url' => 'https://example.com/feed',
            'interval' => 300,
            'ntfy_url' => 'https://ntfy.example.net',
        ];

        new Validate($feed, $config);
    }

    /**
     * Test `crossOriginAuthToken()` with a different ntfy URL and the feed's own token
    */
    public function testCrossOriginTokenWithDifferentNtfyUrlAndOwnToken(): void
    {
        $config = self::createStub(Config::class);
        $config->method('getMinCheckInterval')->willReturn(self::$minCheckInterval);
        $config->method('getNotificationService')->willReturn('ntfy');
        $config->method('getNtfyUrl')->willReturn('https://ntfy.example.com');
        $config->method('getNtfyToken')->willReturn('global-token');

        $feed = [
            'name' => 'Hello World',
            'url' => 'https://www.example.com/feed.rss',
            'interval' => 300,
            'ntfy_url' => 'https://ntfy.example.net',
            'ntfy_token' => 'feed-token',
        ];

        $validate = new Validate($feed, $config);

        $this->assertSame('feed-token', $validate->get()['ntfy_token']);
    }

    /**
     * Test `crossOriginToken()` with different Ntfy URL and no global token
     */
    public function testCrossOriginTokenWithDifferentNtfyUrl(): void
    {
        $config = self::createStub(Config::class);
        $config->method('getMinCheckInterval')->willReturn(self::$minCheckInterval);
        $config->method('getNotificationService')->willReturn('ntfy');
        $config->method('getNtfyUrl')->willReturn('https://ntfy.example.com');

        $this->expectNotToPerformAssertions();

        $feed = [
            'name' => 'Hello World',
            'url' => 'https://example.com/feed',
            'interval' => 300,
            'ntfy_url' => 'https://ntfy.example.net',
        ];

        new Validate($feed, $config);
    }

    /**
     * Test `crossOriginToken()` with same URL and token in both feed and global configs
     */
    public function testCrossOriginTokenWithSameURLAndTokenInBoth(): void
    {
        $config = self::createStub(Config::class);
        $config->method('getMinCheckInterval')->willReturn(self::$minCheckInterval);
        $config->method('getNotificationService')->willReturn('ntfy');
        $config->method('getNtfyUrl')->willReturn('https://ntfy.example.com');
        $config->method('getNtfyToken')->willReturn('global-token');

        $this->expectNotToPerformAssertions();

        $feed = [
            'name' => 'Hello World',
            'url' => 'https://example.com/feed',
            'interval' => 300,
            'ntfy_url' => 'https://ntfy.example.com',
            'ntfy_token' => 'global-token'
        ];

        new Validate($feed, $config);
    }

    /**
     * Test `crossOriginToken()` with different URL and same token in both feed and global configs
     */
    public function testCrossOriginTokenWithDifferentNtfyURLAndSameToken(): void
    {
        $config = self::createStub(Config::class);
        $config->method('getMinCheckInterval')->willReturn(self::$minCheckInterval);
        $config->method('getNotificationService')->willReturn('ntfy');
        $config->method('getNtfyUrl')->willReturn('https://ntfy.example.com');
        $config->method('getNtfyToken')->willReturn('global-token');

        $this->expectNotToPerformAssertions();

        $feed = [
            'name' => 'Hello World',
            'url' => 'https://example.com/feed',
            'interval' => 300,
            'ntfy_url' => 'https://ntfy.example.net',
            'ntfy_token' => 'global-token'
        ];

        new Validate($feed, $config);
    }
}
