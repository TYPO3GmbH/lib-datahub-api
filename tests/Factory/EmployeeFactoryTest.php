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
use T3G\DatahubApiLibrary\Factory\EmployeeFactory;

class EmployeeFactoryTest extends TestCase
{
    #[DataProvider('factoryDataProvider')]
    public function testFactory(array $data): void
    {
        $entity = EmployeeFactory::fromArray($data);
        $this->assertEquals($data['uuid'], $entity->getUuid());
        $this->assertEquals($data['role'], $entity->getRole());
        if (null !== $data['leftAt']) {
            $this->assertEquals($data['leftAt'], $entity->getLeftAt()->format(\DateTimeInterface::ATOM));
        } else {
            $this->assertNull($entity->getLeftAt());
        }
        $this->assertEquals($data['joinedAt'], $entity->getJoinedAt()->format(\DateTimeInterface::ATOM));

        if (isset($data['user'])) {
            $this->assertEquals($data['user']['username'], $entity->getUser()->getUsername());
            $this->assertEquals($data['user']['firstName'], $entity->getUser()->getFirstName());
            $this->assertEquals($data['user']['lastName'], $entity->getUser()->getLastName());
        }
        if (isset($data['company'])) {
            $this->assertEquals($data['company']['uuid'], $entity->getCompany()->getUuid());
            $this->assertEquals($data['company']['title'], $entity->getCompany()->getTitle());
            $this->assertEquals($data['company']['email'], $entity->getCompany()->getEmail());
            $this->assertEquals($data['company']['vatId'], $entity->getCompany()->getVatId());
        }
    }

    public static function factoryDataProvider(): array
    {
        return [
            'withUser' => [
                'data' => [
                    'uuid' => '00000000-0000-0000-0000-000000000000',
                    'role' => 'OWNER',
                    'joinedAt' => '2020-02-26T00:00:00+00:00',
                    'leftAt' => null,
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
                    'role' => 'OWNER',
                    'joinedAt' => '2020-02-26T00:00:00+00:00',
                    'leftAt' => null,
                    'company' => [
                        'uuid' => '00000000-0000-0000-0000-000000000000',
                        'companyType' => 'AGENCY',
                        'title' => 'Aldi',
                        'email' => 'aldi-nice-things@example.com',
                        'vatId' => 'DE 123 456 789',
                        'status' => [
                            'isFoundingPartner' => false,
                            'membership' => MembershipType::PLATINUM,
                            'partnerType' => PartnerProgramType::NONE,
                        ],
                    ],
                ],
            ],
            'withLeftAt' => [
                'data' => [
                    'uuid' => '00000000-0000-0000-0000-000000000000',
                    'role' => 'OWNER',
                    'joinedAt' => '2020-02-26T00:00:00+00:00',
                    'leftAt' => '2020-05-26T00:00:00+00:00',
                    'company' => [
                        'uuid' => '00000000-0000-0000-0000-000000000000',
                        'companyType' => 'AGENCY',
                        'title' => 'Aldi',
                        'email' => 'aldi-nice-things@example.com',
                        'vatId' => 'DE 123 456 789',
                        'status' => [
                            'isFoundingPartner' => false,
                            'membership' => MembershipType::PLATINUM,
                            'partnerType' => PartnerProgramType::NONE,
                        ],
                    ],
                ],
            ],
        ];
    }
}
