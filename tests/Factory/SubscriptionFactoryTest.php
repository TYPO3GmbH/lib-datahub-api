<?php

declare(strict_types=1);

/*
 * This file is part of the package t3g/datahub-api-library.
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\DatahubApiLibrary\Tests\Factory;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use T3G\DatahubApiLibrary\Enum\CertificationType;
use T3G\DatahubApiLibrary\Enum\MembershipType;
use T3G\DatahubApiLibrary\Enum\PartnerProgramType;
use T3G\DatahubApiLibrary\Enum\SubscriptionStatus;
use T3G\DatahubApiLibrary\Enum\SubscriptionType;
use T3G\DatahubApiLibrary\Factory\SubscriptionFactory;

class SubscriptionFactoryTest extends TestCase
{
    #[DataProvider('factoryDataProvider')]
    public function testFactory(array $data): void
    {
        $entity = SubscriptionFactory::fromArray($data);
        $this->assertEquals($data['uuid'], $entity->getUuid());
        $this->assertEquals($data['subscriptionIdentifier'], $entity->getSubscriptionIdentifier());
        $this->assertEquals($data['subscriptionType'], $entity->getSubscriptionType());
        $this->assertEquals($data['subscriptionSubType'], $entity->getSubscriptionSubType());
        $this->assertEquals($data['subscriptionStatus'], $entity->getSubscriptionStatus());
        $this->assertEquals($data['validUntil'], $entity->getValidUntil()->format(\DateTimeInterface::ATOM));
        $this->assertEquals($data['cancellationDeadline'], $entity->getCancellationDeadline()->format(\DateTimeInterface::ATOM));
        $this->assertEquals($data['payload'] ?? null, $entity->getPayload());
        $this->assertEquals($data['history'] ?? null, $entity->getHistory());

        if (isset($data['user'])) {
            $this->assertEquals($data['user']['username'], $entity->getUser()->getUsername());
            $this->assertEquals($data['user']['firstName'], $entity->getUser()->getFirstName());
            $this->assertEquals($data['user']['lastName'], $entity->getUser()->getLastName());
            $this->assertSame($data['user']['status'], $entity->getUser()->getStatus());
        }
        if (isset($data['company'])) {
            $this->assertEquals($data['company']['uuid'], $entity->getCompany()->getUuid());
            $this->assertEquals($data['company']['title'], $entity->getCompany()->getTitle());
            $this->assertEquals($data['company']['email'], $entity->getCompany()->getEmail());
            $this->assertEquals($data['company']['vatId'], $entity->getCompany()->getVatId());
            $this->assertSame($data['company']['status'], $entity->getCompany()->getStatus());
        }
    }

    public static function factoryDataProvider(): array
    {
        return [
            'withUser' => [
                'data' => [
                    'uuid' => '00000000-0000-0000-0000-000000000000',
                    'subscriptionIdentifier' => 'sub_aaaaa',
                    'subscriptionType' => SubscriptionType::MEMBERSHIP,
                    'subscriptionSubType' => MembershipType::BRONZE,
                    'subscriptionStatus' => SubscriptionStatus::ACTIVE,
                    'validUntil' => '2020-02-26T00:00:00+00:00',
                    'cancellationDeadline' => '2021-02-26T00:00:00+00:00',
                    'history' => 'husel pusel',
                    'payload' => ['baz' => 'benzer'],
                    'user' => [
                        'username' => 'oelie-boelie',
                        'firstName' => 'Oelie',
                        'lastName' => 'Boelie',
                        'status' => [
                            'membership' => MembershipType::COMMUNITY,
                            'certifications' => [CertificationType::TCCD],
                        ],
                    ],
                ],
            ],
            'withCompany' => [
                'data' => [
                    'uuid' => '00000000-0000-0000-0000-000000000000',
                    'subscriptionIdentifier' => 'sub_aaaaa',
                    'subscriptionType' => SubscriptionType::MEMBERSHIP,
                    'subscriptionSubType' => MembershipType::BRONZE,
                    'subscriptionStatus' => SubscriptionStatus::ACTIVE,
                    'validUntil' => '2020-02-26T00:00:00+00:00',
                    'cancellationDeadline' => '2021-02-26T00:00:00+00:00',
                    'history' => 'husel pusel',
                    'payload' => ['baz' => 'benzer'],
                    'company' => [
                        'uuid' => '00000000-0000-0000-0000-000000000000',
                        'companyType' => 'AGENCY',
                        'title' => 'Aldi',
                        'email' => 'aldi-nice-things@example.com',
                        'vatId' => 'DE 123 456 789',
                        'status' => [
                            'isFoundingPartner' => false,
                            'membership' => MembershipType::GOLD,
                            'partnerType' => PartnerProgramType::NONE,
                        ],
                    ],
                ],
            ],
        ];
    }
}
