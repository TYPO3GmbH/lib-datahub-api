<?php

declare(strict_types=1);

/*
 * This file is part of the package t3g/datahub-api-library.
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\DatahubApiLibrary\Tests\Demand;

use PHPUnit\Framework\TestCase;
use T3G\DatahubApiLibrary\Demand\OrderSearchDemand;

class OrderSearchDemandTest extends TestCase
{
    public function testConstructor(): void
    {
        $orderSearchDemand = new OrderSearchDemand();

        $this->assertNull($orderSearchDemand->getCompanyUuid());
        $this->assertNull($orderSearchDemand->getDateFrom());
        $this->assertNull($orderSearchDemand->getDateUntil());
        $this->assertNull($orderSearchDemand->getSearchTerm());
        $this->assertSame(json_encode($orderSearchDemand, JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT), '{"dateField":"createdAt"}');
    }

    public function testWithUserId(): void
    {
        $orderSearchDemand = (new OrderSearchDemand())->withCompanyUuid('7bf7be08-bdb1-4823-ad24-b45d45a520a6');

        $this->assertSame('7bf7be08-bdb1-4823-ad24-b45d45a520a6', $orderSearchDemand->getCompanyUuid());
        $this->assertNull($orderSearchDemand->getDateFrom());
        $this->assertNull($orderSearchDemand->getDateUntil());
        $this->assertNull($orderSearchDemand->getSearchTerm());
        $this->assertSame(json_encode($orderSearchDemand, JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT), '{"companyUuid":"7bf7be08-bdb1-4823-ad24-b45d45a520a6","dateField":"createdAt"}');
    }

    public function testWithDateFrom(): void
    {
        $orderSearchDemand = (new OrderSearchDemand())->withDateFrom(new \DateTime('@187485'));

        $this->assertNull($orderSearchDemand->getCompanyUuid());
        $this->assertInstanceOf(\DateTime::class, $orderSearchDemand->getDateFrom());
        $this->assertNull($orderSearchDemand->getDateUntil());
        $this->assertNull($orderSearchDemand->getSearchTerm());
        $this->assertSame(json_encode($orderSearchDemand, JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT), '{"dateFrom":"1970-01-03T04:04:45.000+00:00","dateField":"createdAt"}');
    }

    public function testWithDateUntil(): void
    {
        $orderSearchDemand = (new OrderSearchDemand())->withDateUntil(new \DateTime('@1557795489'));

        $this->assertNull($orderSearchDemand->getCompanyUuid());
        $this->assertNull($orderSearchDemand->getDateFrom());
        $this->assertInstanceOf(\DateTime::class, $orderSearchDemand->getDateUntil());
        $this->assertNull($orderSearchDemand->getSearchTerm());
        $this->assertSame(json_encode($orderSearchDemand, JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT), '{"dateUntil":"2019-05-14T00:58:09.000+00:00","dateField":"createdAt"}');
    }

    public function testWithSearchTerm(): void
    {
        $orderSearchDemand = (new OrderSearchDemand())->withSearchTerm('foo');

        $this->assertNull($orderSearchDemand->getCompanyUuid());
        $this->assertNull($orderSearchDemand->getDateFrom());
        $this->assertNull($orderSearchDemand->getDateUntil());
        $this->assertSame('foo', $orderSearchDemand->getSearchTerm());
        $this->assertSame(json_encode($orderSearchDemand, JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT), '{"searchTerm":"foo","dateField":"createdAt"}');
    }

    public function testWithDateField(): void
    {
        $orderSearchDemand = (new OrderSearchDemand())->withDateField(OrderSearchDemand::DATE_FIELD_LAST_INVOICE_DATE);

        $this->assertNull($orderSearchDemand->getCompanyUuid());
        $this->assertNull($orderSearchDemand->getDateFrom());
        $this->assertNull($orderSearchDemand->getDateUntil());
        $this->assertSame(OrderSearchDemand::DATE_FIELD_LAST_INVOICE_DATE, $orderSearchDemand->getDateField());
        $this->assertSame(json_encode($orderSearchDemand, JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT), '{"dateField":"lastInvoiceDate"}');
    }

    public function testUnknownDateFieldThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new OrderSearchDemand())->withDateField('thisIsNotAField');
    }
}
