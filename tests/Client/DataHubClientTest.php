<?php

declare(strict_types=1);

/*
 * This file is part of the package t3g/datahub-api-library.
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\DatahubApiLibrary\Tests\Client;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Uri;
use Monolog\Handler\TestHandler;
use Monolog\Level;
use Monolog\Logger;
use PHPUnit\Framework\TestCase;
use T3G\DatahubApiLibrary\Client\DataHubClient;
use T3G\DatahubApiLibrary\Exception\DatahubResponseException;

class DataHubClientTest extends TestCase
{
    private TestHandler $logHandler;

    protected function setUp(): void
    {
        $this->logHandler = new TestHandler();
    }

    public function testSuccessfulRequestLogsNeitherTokenNorResponseContent(): void
    {
        $client = $this->getClient(new Response(200, ['Content-Type' => 'application/json', 'Set-Cookie' => 'session=secret'], '{"email":"jane@example.com"}'));

        $response = $client->request('GET', new Uri('/users/jane'));

        $this->assertSame('{"email":"jane@example.com"}', (string) $response->getBody());
        $context = $this->getLogContext(Level::Debug, '[Datahub API Client] Datahub request');
        $this->assertSame(['**********'], $context['request']['headers']['Authorization']);
        $this->assertSame(['**********'], $context['response']['headers']['Set-Cookie']);
        $this->assertArrayNotHasKey('content', $context['response']);
        $this->assertStringNotContainsString('SomeToken', json_encode($context, JSON_THROW_ON_ERROR));
    }

    public function testSuccessfulRequestLogsResponseContentWhenEnabled(): void
    {
        $client = $this->getClient(new Response(200, ['Content-Type' => 'application/json'], '{"email":"jane@example.com"}'), true);

        $response = $client->request('GET', new Uri('/users/jane'));

        $this->assertSame('{"email":"jane@example.com"}', (string) $response->getBody());
        $context = $this->getLogContext(Level::Debug, '[Datahub API Client] Datahub request');
        $this->assertSame('{"email":"jane@example.com"}', $context['response']['content']);
        $this->assertSame(['**********'], $context['request']['headers']['Authorization']);
    }

    public function testFailedRequestLogsResponseContentWithoutToken(): void
    {
        $client = $this->getClient(new Response(403, ['Content-Type' => 'application/json'], '{"title":"Forbidden"}'));

        try {
            $client->request('GET', new Uri('/users/jane'));
            $this->fail('Expected a DatahubResponseException');
        } catch (DatahubResponseException) {
        }

        $context = $this->getLogContext(Level::Error, '[Datahub API Client] Error carrying out Datahub request');
        $this->assertSame(['**********'], $context['request']['headers']['Authorization']);
        $this->assertSame('{"title":"Forbidden"}', $context['response']['content']);
    }

    private function getClient(Response $response, bool $logResponseContent = false): DataHubClient
    {
        $logger = new Logger('testing-channel');
        $logger->pushHandler($this->logHandler);

        return new DataHubClient(new Client(['handler' => new MockHandler([$response])]), new HttpFactory(), 'SomeToken', 'https://datahub.typo3.com/api', $logger, $logResponseContent);
    }

    /**
     * @return array<string, mixed>
     */
    private function getLogContext(Level $level, string $message): array
    {
        foreach ($this->logHandler->getRecords() as $record) {
            if ($record->level === $level && $record->message === $message) {
                return $record->context;
            }
        }
        $this->fail(sprintf('No %s log record "%s"', $level->getName(), $message));
    }
}
