<?php

declare(strict_types=1);

/*
 * This file is part of the package t3g/datahub-api-library.
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\DatahubApiLibrary\Tests\Api;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use T3G\DatahubApiLibrary\Api\CheckoutApi;
use T3G\DatahubApiLibrary\Dto\CheckoutItemDto;
use T3G\DatahubApiLibrary\Dto\CheckoutPayloadDto;
use T3G\DatahubApiLibrary\Enum\CheckoutScope;
use T3G\DatahubApiLibrary\Enum\LegalBody;
use T3G\DatahubApiLibrary\Request\RequestContext;

class CheckoutApiTest extends AbstractApiTestCase
{
    /**
     * @var list<array{request: RequestInterface}>
     */
    private array $history = [];

    public function testCreateCheckoutSessionSendsPayload(): void
    {
        $response = $this->createApi(['customerSessionClientSecret' => 'cuss_secret', 'legalBody' => 't3company', 'mode' => 'payment', 'currency' => 'eur', 'amount' => 100, 'products' => [], 'licenses' => [0]])
            ->createCheckoutSession(RequestContext::fromCombinedIdentifier('organization:4c3b2a10-0000-0000-0000-000000000000'), 'elts', new CheckoutPayloadDto([new CheckoutItemDto('price_1', 2, ['version' => '9.5'])]));

        $this->assertSame('t3company', $response['legalBody']);
        $request = $this->history[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/api/checkout/elts/checkout-session', $request->getUri()->getPath());
        $this->assertStringContainsString('context%5Btype%5D=organization', $request->getUri()->getQuery());
        $this->assertSame(
            ['items' => [['priceId' => 'price_1', 'quantity' => 2, 'metadata' => ['version' => '9.5']]], 'addressUuid' => null, 'referenceNumber' => null, 'payByInvoice' => false, 'offerUuid' => null, 'legalBody' => null, 'licensesUsedFor' => []],
            json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR)
        );
    }

    public function testCreateCheckoutSessionSupportsLegacyItems(): void
    {
        $this->createApi([])->createCheckoutSession(RequestContext::fromCombinedIdentifier('user:max.muster'), 'certification', [['priceId' => 'price_1', 'quantity' => 1]]);

        $this->assertSame(['items' => [['priceId' => 'price_1', 'quantity' => 1]]], json_decode((string) $this->history[0]['request']->getBody(), true, 512, JSON_THROW_ON_ERROR));
    }

    public function testCreateCheckoutSessionSendsLegalBody(): void
    {
        $this->createApi([])->createCheckoutSession(RequestContext::fromCombinedIdentifier('user:max.muster'), CheckoutScope::SIMPLE_PRODUCT, new CheckoutPayloadDto([new CheckoutItemDto('price_1')], legalBody: LegalBody::TYPO3_ASSOCIATION));

        $request = $this->history[0]['request'];
        $this->assertSame('/api/checkout/simple_product/checkout-session', $request->getUri()->getPath());
        $this->assertSame(LegalBody::TYPO3_ASSOCIATION, json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR)['legalBody']);
    }

    public function testGetPricingInformationSendsPayload(): void
    {
        $this->createApi([])->getPricingInformation(RequestContext::fromCombinedIdentifier('user:max.muster'), 'membership', new CheckoutPayloadDto([new CheckoutItemDto('price_1')], 'address-uuid'));

        $request = $this->history[0]['request'];
        $this->assertSame('/api/checkout/membership/pricing-information', $request->getUri()->getPath());
        $this->assertSame('address-uuid', json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR)['addressUuid']);
    }

    public function testGetPricingInformationSupportsLegacyArguments(): void
    {
        $this->createApi([])->getPricingInformation(RequestContext::fromCombinedIdentifier('user:max.muster'), 'membership', 'address-uuid', [['priceId' => 'price_1', 'quantity' => 1]]);

        $this->assertSame(['items' => [['priceId' => 'price_1', 'quantity' => 1]], 'addressUuid' => 'address-uuid'], json_decode((string) $this->history[0]['request']->getBody(), true, 512, JSON_THROW_ON_ERROR));
    }

    public function testFinalizeOrderReturnsIntent(): void
    {
        $response = $this->createApi(['orderNumber' => 'STR-1', 'intent' => ['type' => 'setup', 'clientSecret' => 'seti_secret'], 'hostedInvoiceUrl' => null, 'payment_intent_client_secret' => 'seti_secret', 'hosted_invoice_url' => null])
            ->finalizeOrder(RequestContext::fromCombinedIdentifier('organization:4c3b2a10-0000-0000-0000-000000000000'), 'suite', new CheckoutPayloadDto([new CheckoutItemDto('price_1')], 'address-uuid', 'PO-42', true));

        $this->assertSame(['type' => 'setup', 'clientSecret' => 'seti_secret'], $response['intent']);
        $request = $this->history[0]['request'];
        $this->assertSame('/api/checkout/suite/finalize-order', $request->getUri()->getPath());
        $body = json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('PO-42', $body['referenceNumber']);
        $this->assertTrue($body['payByInvoice']);
    }

    public function testGetBillingPortalSessionSendsReturnUrl(): void
    {
        $this->createApi(['url' => 'https://billing.stripe.com/session'])->getBillingPortalSession(RequestContext::fromCombinedIdentifier('user:max.muster'), 'membership', 'https://my.typo3.org/membership');

        $this->assertSame(['return_url' => 'https://my.typo3.org/membership'], json_decode((string) $this->history[0]['request']->getBody(), true, 512, JSON_THROW_ON_ERROR));
    }

    /**
     * @param array<mixed> $responseBody
     */
    private function createApi(array $responseBody): CheckoutApi
    {
        $handlerStack = HandlerStack::create(new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode($responseBody, JSON_THROW_ON_ERROR)),
        ]));
        $handlerStack->push(Middleware::history($this->history));

        return new CheckoutApi($this->getClient($handlerStack));
    }
}
