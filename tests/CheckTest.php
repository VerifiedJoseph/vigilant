<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use MockFileSystem\MockFileSystem as mockfs;
use Vigilant\Check;
use Vigilant\Cache;
use Vigilant\Feed\Details;
use Vigilant\Config;
use Vigilant\Logger;
use Vigilant\Request;
use GuzzleHttp;
use ReflectionClass;

#[CoversClass(Check::class)]
#[UsesClass(Details::class)]
#[UsesClass(Request::class)]
#[UsesClass(Config::class)]
#[UsesClass(Logger::class)]
#[UsesClass(\Vigilant\Cache::class)]
#[UsesClass(\Vigilant\Message::class)]
#[UsesClass(\Vigilant\Helper\File::class)]
#[UsesClass(\Vigilant\Helper\Json::class)]
class CheckTest extends TestCase
{
    private static Config $config;
    private static Logger $logger;

    /** @var array<string, mixed> $feed */
    private array $feed = [
        'name' => 'Example',
        'url' => 'https://www.example.com/feed.rss',
        'interval' => 300
    ];

    /** @var array<string, mixed> $cache */
    private array $cache = [
        'feed_url' => 'https://www.example.com/feed.rss',
        'first_check' => 1666292400,
        'last_check' => 1666292400,
        'next_check' => 0,
        'error_count' => 0,
        'items' => ['4a12f90c6959a0b0cc134ea2a0564ade5d779c50'],
        'version' => 1
    ];

    public static function setUpBeforeClass(): void
    {
        mockfs::create();

        /** @var \PHPUnit\Framework\MockObject\Stub&Config */
        $config = self::createStub(Config::class);
        $config->method('getCachePath')->willReturn(mockfs::getUrl('/'));
        $config->method('getCacheFormatVersion')->willReturn(1);
        $config->method('getTimezone')->willReturn('UTC');
        $config->method('getUserAgent')->willReturn('Vigilant/Test (https://github.com/VerifiedJoseph/vigilant)');
        self::$config = $config;

        self::$logger = new Logger('UTC');
    }

    public function setup(): void
    {
        mockfs::create();
    }

    /**
     * Test `isDue()`
     */
    public function testIsDue(): void
    {
        $details = new Details($this->feed);
        $check = new check(
            $details,
            new Request(self::$config->getUserAgent()),
            self::$config,
            self::$logger
        );

        $this->assertTrue($check->isDue());
    }

    /**
     * Test `isDue()` false
     */
    public function testIsDueFalse(): void
    {
        $cacheData = $this->cache;
        $cacheData['last_check'] = time() + 60;

        $this->createCacheFIle(sha1($this->feed['url']), $cacheData);

        $details = new Details($this->feed);
        $check = new check(
            $details,
            new Request(self::$config->getUserAgent()),
            self::$config,
            self::$logger
        );

        $this->assertFalse($check->isDue());
    }

    /**
     * Test `getNextCheckDate()`
     */
    public function testGetNextCheckDate(): void
    {
        $details = new Details($this->feed);
        $check = new check(
            $details,
            new Request(self::$config->getUserAgent()),
            self::$config,
            self::$logger
        );

        $this->assertEquals('1970-01-01 00:00:00', $check->getNextCheckDate());
    }

    /**
     * test `check()` with a first time check
     */
    public function testCheckFirstTime(): void
    {
        $this->createCacheFIle(sha1($this->feed['url']), []);

        $mock = new GuzzleHttp\Handler\MockHandler([
            new GuzzleHttp\Psr7\Response(200, body: (string) file_get_contents('tests/files/rss-feed.xml'))
        ]);
        $fetch = new Request(
            self::$config->getUserAgent(),
            new \GuzzleHttp\Client([
                'handler' => GuzzleHttp\HandlerStack::create($mock)
            ])
        );

        $details = new Details($this->feed);
        $check = new check($details, $fetch, self::$config, self::$logger);

        $this->expectOutputRegex('/First feed check, not sending notifications for found items/');

        $check->check();
        $this->assertCount(0, $check->getMessages());
        $this->assertNotEquals('1970-01-01 00:00:00', $check->getNextCheckDate());

        $cacheData = $this->getCacheData(sha1($this->feed['url']));

        $this->assertContains('4a12f90c6959a0b0cc134ea2a0564ade5d779c50', $cacheData['items']);
        $this->assertContains('3d06d98f7e2ffa7eb1d8ad17f44fa9568088b899', $cacheData['items']);
    }

    /**
     * Test `check()` with a cache file for feed
     */
    public function testCheckWithCache(): void
    {
        $this->createCacheFIle(sha1($this->feed['url']), $this->cache);

        $mock = new GuzzleHttp\Handler\MockHandler([
            new GuzzleHttp\Psr7\Response(200, body: (string) file_get_contents('tests/files/rss-feed.xml'))
        ]);
        $fetch = new Request(
            self::$config->getUserAgent(),
            new \GuzzleHttp\Client([
                'handler' => GuzzleHttp\HandlerStack::create($mock)
            ])
        );

        $details = new Details($this->feed);
        $check = new check($details, $fetch, self::$config, self::$logger);

        $this->expectOutputRegex('/Found 1 new item\(s\)/');

        $check->check();
        $messages = $check->getMessages();

        $this->assertCount(1, $messages);
        $this->assertEquals('Item 2', $messages[0]->getTitle());
        $this->assertEquals('This is item 2', $messages[0]->getBody());
    }

    /**
     * Test `cacheHashes()`
     */
    public function testCacheHashes(): void
    {
        $this->createCacheFIle(sha1($this->feed['url']), $this->cache);

        $mock = new GuzzleHttp\Handler\MockHandler([
            new GuzzleHttp\Psr7\Response(200, body: (string) file_get_contents('tests/files/rss-feed.xml'))
        ]);
        $fetch = new Request(
            self::$config->getUserAgent(),
            new \GuzzleHttp\Client([
                'handler' => GuzzleHttp\HandlerStack::create($mock)
            ])
        );

        $details = new Details($this->feed);
        $check = new check($details, $fetch, self::$config, self::$logger);

        $this->expectOutputRegex('/Found 1 new item\(s\)/');

        $check->check();
        $messages = $check->getMessages();

        $check->cacheHashes([$messages[0]->getId(), null]);

        $reflection = new ReflectionClass($check);
        $cache = $reflection->getProperty('cache')->getValue($check);

        $this->assertContains($messages[0]->getId(), $cache->getItems());
        $this->assertNotContains(null, $cache->getItems());

        $cacheData = $this->getCacheData(sha1($this->feed['url']));
        $this->assertContains($messages[0]->getId(), $cacheData['items']);
        $this->assertNotContains(null, $cacheData['items']);
    }

    /**
     * Test `check()` with a feed that has `title_override` configured in its feed.yaml entry
     */
    public function testCheckWithTitleOverrideConfigured(): void
    {
        $feed = $this->feed;
        $feed['title_override'] = 'An overridden item title';

        $this->createCacheFIle(sha1($feed['url']), $this->cache);

        $mock = new GuzzleHttp\Handler\MockHandler([
            new GuzzleHttp\Psr7\Response(200, body: (string) file_get_contents('tests/files/rss-feed.xml'))
        ]);
        $request = new Request(
            self::$config->getUserAgent(),
            new \GuzzleHttp\Client([
                'handler' => GuzzleHttp\HandlerStack::create($mock)
            ])
        );

        $details = new Details($feed);
        $check = new Check($details, $request, self::$config, self::$logger);

        $this->expectOutputRegex('/Found 1 new item\(s\)/');

        $check->check();
        $messages = $check->getMessages();

        $this->assertEquals($feed['title_override'], $messages[0]->getTitle());
    }

    /**
     * Test `check()` when fetching a feed failed
     */
    public function testCheckFetchError(): void
    {
        $this->createCacheFIle(sha1($this->feed['url']), $this->cache);

        $mock = new GuzzleHttp\Handler\MockHandler([
            new GuzzleHttp\Psr7\Response(404),
        ]);
        $fetch = new Request(
            self::$config->getUserAgent(),
            new \GuzzleHttp\Client([
                'handler' => GuzzleHttp\HandlerStack::create($mock)
            ])
        );

        $details = new Details($this->feed);
        $check = new check($details, $fetch, self::$config, self::$logger);

        $this->expectOutputRegex('/Failed to fetch/');

        $check->check();

        $reflection = new ReflectionClass($check);
        $this->assertTrue($reflection->getProperty('checkError')->getValue($check));
    }

    /**
     * Test `check()` when fetching a feed has repeatedly failed (4 times over different checks)
     * triggering a message notifying the user of the failures.
     */
    public function testCheckFetchErrorMessage(): void
    {
        $this->createCacheFIle(sha1($this->feed['url']), $this->cache);

        $mock = new GuzzleHttp\Handler\MockHandler([
            new GuzzleHttp\Psr7\Response(404),
            new GuzzleHttp\Psr7\Response(404),
            new GuzzleHttp\Psr7\Response(404),
            new GuzzleHttp\Psr7\Response(404)
        ]);
        $fetch = new Request(
            self::$config->getUserAgent(),
            new \GuzzleHttp\Client([
                'handler' => GuzzleHttp\HandlerStack::create($mock)
            ])
        );

        $details = new Details($this->feed);

        $this->expectOutputRegex('/Failed to fetch/');

        for ($i = 1; $i < 5; $i++) {
            $check = new check(
                $details,
                $fetch,
                self::$config,
                self::$logger
            );

            $check->check();
            $messages = $check->getMessages();

            if ($i === 4) {
                $this->assertCount(1, $messages);
                $this->assertEquals('[Vigilant] Error when fetching Example', $messages[0]->getTitle());
                $this->assertEquals(
                    'Failed to fetch: https://www.example.com/feed.rss (404 Not Found)',
                    $messages[0]->getBody()
                );
            }
        }
    }

    /**
     * Create cache file in mock file system
     * @param string $filename
     * @param array<string, mixed> $data
     */
    private function createCacheFIle(string $filename, array $data): void
    {
        file_put_contents(mockfs::getUrl('/' . $filename), json_encode($data));
    }

    /**
     * Return cache file from mock file system
     * @param string $filename
     * @return array<string, mixed>
     */
    private function getCacheData(string $filename): array
    {
        $json = (string) file_get_contents(mockfs::getUrl('/' . $filename));
        return json_decode($json, associative: true);
    }
}
