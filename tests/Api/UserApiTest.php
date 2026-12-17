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
use Psr\Http\Message\RequestInterface;
use T3G\DatahubApiLibrary\Api\UserApi;
use T3G\DatahubApiLibrary\Entity\Certification;
use T3G\DatahubApiLibrary\Entity\User;
use T3G\DatahubApiLibrary\Enum\CertificationVersion;
use T3G\DatahubApiLibrary\Enum\CompanyType;
use T3G\DatahubApiLibrary\Enum\MembershipType;
use T3G\DatahubApiLibrary\Enum\SubscriptionStatus;
use T3G\DatahubApiLibrary\Enum\SubscriptionType;

class UserApiTest extends AbstractApiTestCase
{
    public function testGetUser(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetUserResponse.php',
        ]);
        $api = new UserApi($this->getClient($handler));
        $response = $api->getUser('oelie-boelie');
        $this->assertEquals('oelie-boelie', $response->getUsername());
        $this->assertCount(2, $response->getAddresses());
        $this->assertCount(2, $response->getPostalAddresses());
        $this->assertCount(2, $response->getLinks());
        $this->assertCount(1, $response->getCertifications());
        $this->assertEquals('COMMUNITY', $response->getMembership()->getSubscriptionSubType());
        $this->assertEquals([
            'membership' => 'COMMUNITY',
        ], $response->getStatus());
    }

    public function testGetUserWithOrders(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetUserResponseWithOrders.php',
        ]);
        $response = (new UserApi($this->getClient($handler)))
            ->getUser('oelie-boelie', true);
        $this->assertEquals('oelie-boelie', $response->getUsername());
        $orders = $response->getOrders();
        $this->assertCount(1, $orders);
        $this->assertSame('A12345', $orders[0]->getOrderNumber());
        $this->assertSame(['items' => [['foo' => 'bar']]], $orders[0]->getPayload());
        $this->assertEquals('COMMUNITY', $response->getMembership()->getSubscriptionSubType());
    }

    public function testGetUserWithSubscriptions(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetUserResponseWithSubscriptions.php',
        ]);
        $response = (new UserApi($this->getClient($handler)))
            ->getUser('oelie-boelie', false, true);
        $this->assertEquals('oelie-boelie', $response->getUsername());

        $subscriptions = $response->getSubscriptions();
        $this->assertCount(1, $subscriptions);
        $this->assertEquals('COMMUNITY', $response->getMembership()->getSubscriptionSubType());
        $this->assertSame('00000000-0000-0000-0000-000000000000', $subscriptions[0]->getUuid());
        $this->assertSame('sub_AAAAAAAAA', $subscriptions[0]->getSubscriptionIdentifier());
        $this->assertSame(SubscriptionType::MEMBERSHIP, $subscriptions[0]->getSubscriptionType());
        $this->assertSame(MembershipType::COMMUNITY, $subscriptions[0]->getSubscriptionSubType());
        $this->assertSame(SubscriptionStatus::ACTIVE, $subscriptions[0]->getSubscriptionStatus());
        $this->assertSame(['items' => [['foo' => 'bar']]], $subscriptions[0]->getPayload());
    }

    public function testGetSearchUsers(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetSearchUserResponse.php',
        ]);
        $response = (new UserApi($this->getClient($handler)))
            ->search('oelie-boelie');
        $this->assertCount(2, $response);
    }

    public function testGetProfile(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetProfileResponse.php',
        ]);
        $api = new UserApi($this->getClient($handler));
        $response = $api->getProfile('oelie-boelie');
        $this->assertEquals('oelie-boelie', $response->getUsername());
        $this->assertEquals('Oelie', $response->getFirstName());
        $this->assertEquals('Boelie', $response->getLastName());
        $this->assertEquals('oelie@boelie.nl', $response->getPrimaryEmail());
        $this->assertNull($response->getPhone());
    }

    public function testUpdateUser(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetUserResponse.php',
        ]);
        $api = new UserApi($this->getClient($handler));
        $response = $api->updateUser('oelie-boelie', $this->getTestUser());
        $this->assertEquals('oelie-boelie', $response->getUsername());
        $this->assertCount(2, $response->getAddresses());
        $this->assertCount(2, $response->getLinks());
        $this->assertCount(1, $response->getCertifications());
        $this->assertEquals('COMMUNITY', $response->getMembership()->getSubscriptionSubType());
    }

    public function testGetCompanyHistory(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetUserCompaniesResponse.php',
        ]);
        $api = new UserApi($this->getClient($handler));
        $response = $api->getCompanyHistory('oelie-boelie');
        $this->assertCount(1, $response);
        $this->assertEquals(CompanyType::ACADEMIC, $response[0]->getCompany()->getCompanyType());
        $this->assertEquals('Dien Mam International', $response[0]->getCompany()->getTitle());
    }

    public function testGetCompanies(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetUserCompaniesResponse.php',
        ]);
        $api = new UserApi($this->getClient($handler));
        $response = $api->getCompanies('oelie-boelie');
        $this->assertCount(1, $response);
        $this->assertEquals('Dien Mam International', $response[0]->getCompany()->getTitle());
    }

    public function testGetUserSendsWithOpenInvoicesOnlyIfSet(): void
    {
        $history = [];
        $handlerStack = HandlerStack::create(new MockHandler([
            require __DIR__ . '/../Fixtures/GetUserResponse.php',
            require __DIR__ . '/../Fixtures/GetUserResponse.php',
        ]));
        $handlerStack->push(Middleware::history($history));
        $api = new UserApi($this->getClient($handlerStack));

        $api->getUser('oelie-boelie');
        $api->getUser('oelie-boelie', withOpenInvoices: true);

        $this->assertStringNotContainsString('withOpenInvoices', $this->getRequest($history, 0)->getUri()->getQuery());
        $this->assertStringContainsString('withOpenInvoices=1', $this->getRequest($history, 1)->getUri()->getQuery());
    }

    public function testGetCompaniesSendsWithOpenInvoicesOnlyIfSet(): void
    {
        $history = [];
        $handlerStack = HandlerStack::create(new MockHandler([
            require __DIR__ . '/../Fixtures/GetUserCompaniesResponse.php',
            require __DIR__ . '/../Fixtures/GetUserCompaniesResponse.php',
        ]));
        $handlerStack->push(Middleware::history($history));
        $api = new UserApi($this->getClient($handlerStack));

        $api->getCompanies('oelie-boelie');
        $api->getCompanies('oelie-boelie', true);

        $this->assertSame('', $this->getRequest($history, 0)->getUri()->getQuery());
        $this->assertSame('withOpenInvoices=1', $this->getRequest($history, 1)->getUri()->getQuery());
    }

    public function getTestUser(): User
    {
        return (new User())
            ->setUsername('oelie-boelie')
            ->setFirstName('Oelie')
            ->setLastName('Boelie')
            ->setPhone(null);
    }

    public function testCreateCertification(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/PostCertificationResponse.php',
        ]);

        $certification = (new Certification())
            ->setType('TCCE')
            ->setVersion(CertificationVersion::TEN)
            ->setAddress(implode("\r\n", ['Oelie Boelie', 'Geerke 8', '5271 XT Maaskantje']))
            ->setExamUrl('https://exam.typo3.com/exam/00000000-0000-0000-0000-000000000000')
            ->setExamAccessCode('00000000-0000-0000-0000-000000000000')
            ->setExamProctoringInstructions('Vote for Zoidberg!')
            ->setExamStartDate(new \DateTime('2020-06-02T00:00:00+00:00'))
            ->setExamEndDate(new \DateTime('2022-06-02T00:00:00+00:00'))
            ->setExamDuration(90)
        ;

        $api = new UserApi($this->getClient($handler));
        $response = $api->createCertification('oelie-boelie', $certification);
        $this->assertEquals('TCCE', $response->getType());
        $this->assertEquals('2020-06-02T00:00:00+00:00', $response->getExamDate()->format(\DateTimeInterface::ATOM));
        $this->assertEquals('online', $response->getExamLocation());
        $this->assertEquals('UNKNOWN', $response->getStatus());
    }

    public function testUpdateCertification(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/PostCertificationResponse.php',
        ]);

        $certification = (new Certification())
            ->setType('TCCE')
            ->setVersion(CertificationVersion::TEN)
            ->setAddress(implode("\r\n", ['Oelie Boelie', 'Geerke 8', '5271 XT Maaskantje']))
            ->setExamUrl('https://exam.typo3.com/exam/00000000-0000-0000-0000-000000000000')
            ->setExamAccessCode('00000000-0000-0000-0000-000000000000')
            ->setExamProctoringInstructions('Vote for Zoidberg!')
            ->setExamStartDate(new \DateTime('2020-06-02T00:00:00+00:00'))
            ->setExamEndDate(new \DateTime('2022-06-02T00:00:00+00:00'))
            ->setExamDuration(90)
        ;

        $api = new UserApi($this->getClient($handler));
        $response = $api->updateCertification('oelie-boelie', '00000000-0000-0000-0000-000000000000', $certification);
        $this->assertEquals('TCCE', $response->getType());
        $this->assertEquals('2020-06-02T00:00:00+00:00', $response->getExamDate()->format(\DateTimeInterface::ATOM));
        $this->assertEquals('online', $response->getExamLocation());
        $this->assertEquals('UNKNOWN', $response->getStatus());
    }

    public function testGetCertificationList(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetCertificationsResponse.php',
        ]);
        $api = new UserApi($this->getClient($handler));
        $certifications = $api->getCertificationList('oelie-boelie');
        $this->assertCount(2, $certifications);
    }

    public function testCreateUser(): void
    {
        $handler = new MockHandler([
            require __DIR__ . '/../Fixtures/GetUserResponse.php',
        ]);
        $api = new UserApi($this->getClient($handler));
        $response = $api->createUser($this->getTestUser());
        $this->assertEquals('oelie-boelie', $response->getUsername());
        $this->assertCount(2, $response->getAddresses());
        $this->assertCount(2, $response->getPostalAddresses());
        $this->assertCount(2, $response->getLinks());
        $this->assertCount(1, $response->getCertifications());
        $this->assertEquals('COMMUNITY', $response->getMembership()->getSubscriptionSubType());
    }

    /**
     * @param array<int, array{request: RequestInterface}> $history
     */
    private function getRequest(array $history, int $index): RequestInterface
    {
        return $history[$index]['request'];
    }
}
