<?php

declare(strict_types=1);

/*
 * This file is part of the package t3g/datahub-api-library.
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\DatahubApiLibrary\Tests\Enum;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use T3G\DatahubApiLibrary\Enum\PaymentStatus;

class PaymentStatusTest extends TestCase
{
    public static function isDueDataProvider(): array
    {
        return [
            'paid' => [PaymentStatus::PAID, false],
            'void' => [PaymentStatus::VOID, false],
            'open' => [PaymentStatus::OPEN, true],
            'draft' => [PaymentStatus::DRAFT, true],
            'pending' => [PaymentStatus::PENDING, true],
            'failed' => [PaymentStatus::FAILED, true],
            'uncollectible' => [PaymentStatus::UNCOLLECTIBLE, true],
            'no status' => [null, false],
            'unknown status' => ['refunded', false],
        ];
    }

    #[DataProvider('isDueDataProvider')]
    public function testIsDue(?string $status, bool $expected): void
    {
        $this->assertSame($expected, PaymentStatus::isDue($status));
    }
}
