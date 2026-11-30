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
use GuzzleHttp\Psr7\Request;
use T3G\DatahubApiLibrary\Api\EltsPlanApi;
use T3G\DatahubApiLibrary\Assembler\UpdatePaymentStatusAssembler;
use T3G\DatahubApiLibrary\Dto\CreateEltsPlanDto;
use T3G\DatahubApiLibrary\Dto\ProlongEltsPlanDto;
use T3G\DatahubApiLibrary\Enum\EltsPlanType;
use T3G\DatahubApiLibrary\Enum\PaymentStatus;
use T3G\DatahubApiLibrary\Utility\JsonUtility;

class EltsPlanApiTest extends AbstractApiTestCase
{
    public function testCreateEltsPlanForUser(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetEltsPlanResponse.php',
        ]);

        $eltsPlan = $this->getTestEltsPlan();
        $response = (new EltsPlanApi($this->getClient($handler)))
            ->createEltsPlanForUser('oelie-boelie', $eltsPlan);

        $this->assertEquals($eltsPlan->version, $response->getVersion());
        $this->assertEquals($eltsPlan->type, $response->getType());
        $this->assertEquals($eltsPlan->runtime, $response->getRuntimes()[0]->getRuntime());
        $this->assertEquals($eltsPlan->orderNumber, $response->getOrder()->getOrderNumber());
        $this->assertCount(1, $response->getRuntimes());
        $this->assertSame($response->getRuntimes()[0]->getRuntime(), $eltsPlan->runtime);
        $this->assertSame($response->getRuntimes()[0]->getOrder()->getOrderNumber(), $eltsPlan->orderNumber);
        $this->assertCount(0, $response->getExtendables());
        $this->assertCount(1, $response->getInstances());
    }

    public function testCreateEltsPlanForCompany(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetEltsPlanResponse.php',
        ]);

        $eltsPlan = $this->getTestEltsPlan();
        $response = (new EltsPlanApi($this->getClient($handler)))
            ->createEltsPlanForCompany('00000000-0000-0000-0000-000000000000', $eltsPlan);

        $this->assertEquals($eltsPlan->version, $response->getVersion());
        $this->assertEquals($eltsPlan->type, $response->getType());
        $this->assertEquals($eltsPlan->runtime, $response->getRuntimes()[0]->getRuntime());
        $this->assertEquals($eltsPlan->orderNumber, $response->getOrder()->getOrderNumber());
        $this->assertCount(1, $response->getRuntimes());
        $this->assertSame($response->getRuntimes()[0]->getRuntime(), $eltsPlan->runtime);
        $this->assertSame($response->getRuntimes()[0]->getOrder()->getOrderNumber(), $eltsPlan->orderNumber);
        $this->assertCount(0, $response->getExtendables());
        $this->assertCount(1, $response->getInstances());
    }

    public function testGetEltsPlans(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetEltsPlansResponse.php',
        ]);

        $response = (new EltsPlanApi($this->getClient($handler)))->getPlans();

        $plans = $response->getData();
        $this->assertCount(2, $plans);
        $this->assertSame('8.7', $plans[0]->getVersion());
        $this->assertSame('agency', $plans[0]->getType());
        $this->assertSame('Agency Plan 8.7 ELTS', $plans[0]->getTitle());
        $this->assertEquals(new \DateTimeImmutable('2021-04-01T00:00:00+00:00'), $plans[0]->getValidFrom());
        $this->assertEquals(new \DateTimeImmutable('2022-03-31T00:00:00+00:00'), $plans[0]->getValidTo());
        $this->assertCount(1, $plans[0]->getRuntimes());
        $this->assertSame($plans[0]->getRuntimes()[0]->getRuntime(), '2-2');
        $this->assertSame($plans[0]->getRuntimes()[0]->getOrder()->getOrderNumber(), $plans[0]->getOrder()->getOrderNumber());
        $this->assertEquals(new \DateTimeImmutable('2021-04-01T00:00:00+00:00'), $plans[0]->getRuntimes()[0]->getValidFrom());
        $this->assertEquals(new \DateTimeImmutable('2022-03-31T00:00:00+00:00'), $plans[0]->getRuntimes()[0]->getValidTo());
        $this->assertCount(1, $plans[0]->getExtendables());
        $this->assertArrayHasKey('3-3', $plans[0]->getExtendables());
        $this->assertCount(2, $plans[0]->getInstances());
        $this->assertSame(0, $plans[0]->getLicenses());
        $this->assertEquals('GELTS234', $plans[0]->getOrder()->getOrderNumber());
        $this->assertCount(2, $plans[0]->getReleaseNotifications());
        $this->assertCount(2, $plans[0]->getTechnicalContacts());

        $this->assertSame('8.7', $plans[1]->getVersion());
        $this->assertSame('pro', $plans[1]->getType());
        $this->assertSame('Pro Plan 8.7 ELTS', $plans[1]->getTitle());
        $this->assertEquals(new \DateTimeImmutable('2021-04-01T00:00:00+00:00'), $plans[1]->getValidFrom());
        $this->assertEquals(new \DateTimeImmutable('2023-03-31T00:00:00+00:00'), $plans[1]->getValidTo());
        $this->assertCount(1, $plans[1]->getRuntimes());
        $this->assertSame($plans[1]->getRuntimes()[0]->getRuntime(), '2-3');
        $this->assertNull($plans[1]->getRuntimes()[0]->getOrder());
        $this->assertEquals(new \DateTimeImmutable('2021-04-01T00:00:00+00:00'), $plans[1]->getRuntimes()[0]->getValidFrom());
        $this->assertEquals(new \DateTimeImmutable('2023-03-31T00:00:00+00:00'), $plans[1]->getRuntimes()[0]->getValidTo());
        $this->assertCount(0, $plans[1]->getExtendables());
        $this->assertCount(0, $plans[1]->getInstances());
        $this->assertSame(5, $plans[1]->getLicenses());
        $this->assertNull($plans[1]->getOrder());
        $this->assertCount(0, $plans[1]->getReleaseNotifications());
        $this->assertCount(0, $plans[1]->getTechnicalContacts());
    }

    public function testGetEltsPlansExport(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetEltsPlansExportResponse.php',
        ]);

        $response = (new EltsPlanApi($this->getClient($handler)))->getPlans();

        $plans = $response->getData();
        $this->assertCount(5, $plans);
        $this->assertSame('8.7', $plans[0]->getVersion());
        $this->assertSame('single', $plans[0]->getType());
        $this->assertSame('Single Plan', $plans[0]->getTitle());
        $this->assertCount(2, $plans[0]->getRuntimes());
        $this->assertSame($plans[0]->getRuntimes()[0]->getRuntime(), '1-1');
        $this->assertSame($plans[0]->getRuntimes()[0]->getOrder()->getOrderNumber(), 'GELTS123');
        $this->assertCount(0, $plans[0]->getReleaseNotifications());
        $this->assertCount(0, $plans[0]->getTechnicalContacts());

        $this->assertSame('8.7', $plans[1]->getVersion());
        $this->assertSame('agency', $plans[1]->getType());
        $this->assertSame('Agency Plan', $plans[1]->getTitle());
        $this->assertCount(1, $plans[1]->getRuntimes());
        $this->assertSame($plans[1]->getRuntimes()[0]->getRuntime(), '2-2');
        $this->assertNotNull($plans[1]->getRuntimes()[0]->getOrder());
        $this->assertCount(0, $plans[1]->getInstances());
        $this->assertNull($plans[1]->getOrder());
        $this->assertCount(0, $plans[1]->getReleaseNotifications());
        $this->assertCount(0, $plans[1]->getTechnicalContacts());
    }

    public function testGetEltsProducts(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetEltsProductsResponse.php',
        ]);
        $eltsProducts = (new EltsPlanApi($this->getClient($handler)))->getProducts();

        $this->assertCount(1, $eltsProducts);

        $firstPlan = $eltsProducts[0];
        $this->assertSame('8.7', $firstPlan->getVersion());
        $this->assertSame('TYPO3GmbH', $firstPlan->getVendor());
        $this->assertSame('elts-8.7-release', $firstPlan->getRepository());
        $this->assertSame('https://support.typo3.com', $firstPlan->getServiceDesk());
        $this->assertCount(6, $firstPlan->getRuntimes());
    }

    private function getTestEltsPlan(): CreateEltsPlanDto
    {
        $createEltsPlanDto = new CreateEltsPlanDto();
        $createEltsPlanDto->version = '8.7';
        $createEltsPlanDto->type = EltsPlanType::SINGLE;
        $createEltsPlanDto->runtime = '1-3';
        $createEltsPlanDto->orderNumber = 'GELTS123';

        return $createEltsPlanDto;
    }

    public function testDeletePlan(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/NoContentResponse.php',
        ]);
        $api = new EltsPlanApi($this->getClient($handler));
        try {
            $api->deletePlan('c5c729b5-e5c3-42f3-89ce-caa07e670fc2');
            $anExceptionWasThrown = false;
        } catch (\Exception) {
            $anExceptionWasThrown = true;
        }

        $this->assertFalse($anExceptionWasThrown);
    }

    public function testProlongPlan(): void
    {
        $dto = new ProlongEltsPlanDto();
        $dto->sourcePlan = '00000000-0000-0000-0000-000000000000';
        $dto->runtime = '2-2';

        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/PostEltsProlongResponse.php',
        ]);
        $response = (new EltsPlanApi($this->getClient($handler)))->prolongPlan($dto);

        $this->assertSame('11111111-1111-1111-1111-111111111111', $response->getUuid());
        $this->assertEquals('8.7', $response->getVersion());
        $this->assertEquals('single', $response->getType());
        $this->assertSame('2-2', $response->getRuntimes()[0]->getRuntime());
    }

    public function testUpdateRuntimePaymentStatus(): void
    {
        $dto = (new UpdatePaymentStatusAssembler())->create([
            'orderNumber' => 'O12345',
            'paymentStatus' => PaymentStatus::PAID,
        ])->getDto();

        $container = [];
        $mockHandler = new MockHandler([
            require __DIR__ . '/../Fixtures/NoContentResponse.php',
        ]);
        $handlerStack = HandlerStack::create($mockHandler);
        $handlerStack->push(Middleware::history($container));

        (new EltsPlanApi($this->getClient($handlerStack)))->updateRuntimePaymentStatus($dto);

        $this->assertCount(1, $container);

        /** @var Request $request */
        $request = reset($container)['request'];
        $this->assertSame($dto->toArray(), JsonUtility::decode((string) $request->getBody()));
    }
}
