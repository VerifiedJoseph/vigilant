<?php

declare(strict_types=1);

namespace Tests\Notify;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\MockObject\Stub;
use Vigilant\Feed\Details;
use Vigilant\Config;
use Vigilant\Message;
use Vigilant\Request;
use Vigilant\Logger;
use Vigilant\Notify\Notify;
use Vigilant\Notify\Payload;
use Vigilant\Notify\ServiceConfig;

#[CoversClass(Notify::class)]
#[UsesClass(Details::class)]
#[UsesClass(Config::class)]
#[UsesClass(Message::class)]
#[UsesClass(Request::class)]
#[UsesClass(Logger::class)]
#[UsesClass(Payload::class)]
#[UsesClass(ServiceConfig::class)]
class NotifyTest extends TestCase
{
    /** @var array<string, mixed> $feed */
    private array $feed = [
        'name' => 'GitHub status',
        'url' => 'https://www.githubstatus.com/history.rss',
        'interval' => 900
    ];

    public function testSend(): void
    {
        $this->expectOutputRegex('/Sent notification using ntfy/');

        $config = $this->createConfigStub();

        $hashId = '0a4d55a8d778e5022fab701977c5d840bbc486d0';
        $messages = [new Message(
            $hashId,
            'Hello World',
            'Hello??'
        )];

        $notify = new notify(
            new Details($this->feed),
            $config,
            new Logger('UTC')
        );

        $hashIds = $notify->send($messages);
        
        $this->assertEquals([$hashId], $hashIds);
    }

    public function testSendFailure(): void
    {
        $this->expectOutputRegex('/Request failed/');

        $config = $this->createConfigStub();
        $messages = [new Message('1', 'Hello World', 'Hello??')];

        $notify = new notify(
            new Details($this->feed),
            $config,
            new Logger('UTC')
        );

        $mock = new \GuzzleHttp\Handler\MockHandler([
            new \GuzzleHttp\Psr7\Response(
                500
            ),
        ]);
        $handlerStack = \GuzzleHttp\HandlerStack::create($mock);
        $request = new Request(
            $config->getUserAgent(),
            new \GuzzleHttp\Client(['handler' => $handlerStack])
        );

        $reflection = new \ReflectionClass($notify);
        $property = $reflection->getProperty('request');
        $property->setValue($notify, $request);

        $hashIds = $notify->send($messages);

        $this->assertEquals([], $hashIds);
    }

    private function createConfigStub(): Config&Stub
    {
        $config = self::createStub(Config::class);
        $config->method('getNotificationService')->willReturn('ntfy');
        $config->method('getNtfyUrl')->willReturn('https://ntfy.sh');
        $config->method('getNtfyTopic')->willReturn('testing');
        $config->method('getNtfyPriority')->willReturn(0);

        return $config;
    }
}
