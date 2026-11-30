<?php

declare(strict_types=1);

/*
 * This file is part of the package t3g/datahub-api-library.
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\DatahubApiLibrary\Tests\Api;

use GuzzleHttp\Handler\MockHandler;
use T3G\DatahubApiLibrary\Api\VoucherCodeApi;
use T3G\DatahubApiLibrary\Entity\VoucherCode;
use T3G\DatahubApiLibrary\Enum\VoucherCodeStatus;
use T3G\DatahubApiLibrary\Enum\VoucherCodeType;
use T3G\DatahubApiLibrary\Exception\InvalidUuidException;

class VoucherCodeApiTest extends AbstractApiTestCase
{
    public function testGetVoucherCode(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetVoucherCodeResponse.php',
        ]);
        $api = new VoucherCodeApi($this->getClient($handler));
        $response = $api->getVoucherCode('00000000-0000-0000-0000-000000000000');
        $this->assertEquals('Event Voucher', $response->getTitle());
        $this->assertEquals('200 EUR discount for one event ticket', $response->getDescription());
        $this->assertEquals('00000000-0000-0000-0000-000000000000', $response->getUuid());
        $this->assertEquals('00000000-0000-0000-0000-000000000000', $response->getVoucherCode());
        $this->assertEquals('max.muster', $response->getUser()->getUsername());
        $this->assertEquals(VoucherCodeStatus::NEW, $response->getStatus());
        $this->assertEquals(1, $response->getUsages());
        $this->assertEquals(0, $response->getRedemptions());
        $this->assertFalse($response->getIsExpired());
        $this->assertFalse($response->getIsUsed());
        $this->assertTrue($response->getIsRedeemable());
    }

    public function testUpdateVoucherCode(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetVoucherCodeUpdatedResponse.php',
        ]);
        $api = new VoucherCodeApi($this->getClient($handler));
        $response = $api->updateVoucherCode('00000000-0000-0000-0000-000000000000', $this->getTestVoucherCode());
        $this->assertEquals('Event Voucher Updated', $response->getTitle());
        $this->assertEquals('200 EUR discount for one event ticket', $response->getDescription());
        $this->assertEquals('00000000-0000-0000-0000-000000000000', $response->getUuid());
        $this->assertEquals('00000000-0000-0000-0000-000000000000', $response->getVoucherCode());
        $this->assertEquals('max.muster', $response->getUser()->getUsername());
        $this->assertEquals(VoucherCodeStatus::NEW, $response->getStatus());
        $this->assertEquals(1, $response->getUsages());
        $this->assertEquals(0, $response->getRedemptions());
        $this->assertFalse($response->getIsExpired());
        $this->assertFalse($response->getIsUsed());
        $this->assertTrue($response->getIsRedeemable());
    }

    public function testRedeemVoucherCode(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetVoucherCodeUsedResponse.php',
        ]);
        $api = new VoucherCodeApi($this->getClient($handler));
        $response = $api->redeemVoucherCode('00000000-0000-0000-0000-000000000000');
        $this->assertEquals('00000000-0000-0000-0000-000000000000', $response->getUuid());
        $this->assertEquals('00000000-0000-0000-0000-000000000000', $response->getVoucherCode());
        $this->assertEquals('max.muster', $response->getUser()->getUsername());
        $this->assertEquals(VoucherCodeStatus::USED, $response->getStatus());
        $this->assertEquals(1, $response->getUsages());
        $this->assertEquals(1, $response->getRedemptions());
        $this->assertFalse($response->getIsExpired());
        $this->assertTrue($response->getIsUsed());
        $this->assertFalse($response->getIsRedeemable());
    }

    public function testDeleteVoucherCode(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/NoContentResponse.php',
        ]);
        $api = new VoucherCodeApi($this->getClient($handler));
        $api->deleteVoucherCode('00000000-0000-0000-0000-000000000000');
        $this->expectException(InvalidUuidException::class);
        $api->deleteVoucherCode('lidl');
    }

    private function getTestVoucherCode(): VoucherCode
    {
        return (new VoucherCode())
            ->setUuid('00000000-0000-0000-0000-000000000000')
            ->setTitle('Event Voucher')
            ->setDescription('200 EUR discount for one event ticket')
            ->setType(VoucherCodeType::EVENTS)
            ->setExpiresAt(new \DateTime('next month'));
    }
}
