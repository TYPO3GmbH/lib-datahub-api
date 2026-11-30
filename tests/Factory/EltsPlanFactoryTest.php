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
use T3G\DatahubApiLibrary\Enum\EltsPlanType;
use T3G\DatahubApiLibrary\Enum\PaymentStatus;
use T3G\DatahubApiLibrary\Factory\EltsPlanFactory;

class EltsPlanFactoryTest extends TestCase
{
    #[DataProvider('factoryDataProvider')]
    public function testFactory(array $data): void
    {
        $entity = EltsPlanFactory::fromArray($data);

        $this->assertEquals($data['uuid'], $entity->getUuid());
        $this->assertEquals($data['version'], $entity->getVersion());
        $this->assertEquals($data['type'], $entity->getType());
        $this->assertEquals($data['runtimes'][0]['runtime'], $entity->getRuntimes()[0]->getRuntime());
        $this->assertEquals($data['owner'], $entity->getOwner());
        $this->assertEquals($data['ownerData'], $entity->getOwnerData());
        $data['validFrom'] ??= null;
        $this->assertEquals($data['validFrom'] ? new \DateTime($data['validFrom']) : null, $entity->getValidFrom());
        $data['validTo'] ??= null;
        $this->assertEquals($data['validTo'] ? new \DateTime($data['validTo']) : null, $entity->getValidTo());
        $instanceCount = 0;
        if (isset($data['instances'])) {
            $instanceCount = count($data['instances']);
        }
        $this->assertEquals($data['title'] ?? EltsPlanType::getName($data['type']), $entity->getTitle());
        $this->assertCount($instanceCount, $entity->getInstances());

        $releaseNotificationsCount = 0;
        if (isset($data['releaseNotifications'])) {
            $releaseNotificationsCount = count($data['releaseNotifications']);
        }
        $this->assertCount($releaseNotificationsCount, $entity->getReleaseNotifications());

        $technicalContactsCount = 0;
        if (isset($data['technicalContacts'])) {
            $technicalContactsCount = count($data['technicalContacts']);
        }
        $this->assertCount($technicalContactsCount, $entity->getTechnicalContacts());
        $this->assertEquals($data['licenses'] ?? 0, $entity->getLicenses());
    }

    public static function factoryDataProvider(): array
    {
        return [
            'allValuesSet' => [
                'data' => [
                    'uuid' => '00000000-0000-0000-0000-000000000000',
                    'version' => '8.7',
                    'type' => 'agency',
                    'title' => 'Agency Plan',
                    'validFrom' => '2020-04-01T00:00:00+00:00',
                    'validTo' => '2023-03-31T00:00:00+00:00',
                    'runtimes' => [
                        [
                            'uuid' => '00000000-0000-0000-0000-000000000000',
                            'runtime' => '1-3',
                            'orderNumber' => 'GELTS123',
                            'paymentStatus' => PaymentStatus::PAID,
                        ],
                    ],
                    'licenses' => null,
                    'owner' => 'user:max.muster',
                    'ownerData' => [
                        'title' => 'Max Muster',
                        'email' => 'max@example.com',
                    ],
                    'instances' => [
                        [
                            'uuid' => 'add4c176-5fda-4b02-a877-ca3f4d48ca3f',
                            'name' => 'Wololo',
                            'owner' => 'user:max.muster',
                            'technicalContacts' => [],
                        ],
                    ],
                    'releaseNotifications' => [
                        [
                            'uuid' => '33333333-3333-3333-3333-333333333333',
                            'name' => 'From Plan 2.1',
                            'email' => 'from-plan1@typo3.com',
                            'inherited' => true,
                            'owner' => 'organization:00000000-0000-0000-0000-000000000000',
                            'accepted' => false,
                        ],
                    ],
                    'technicalContacts' => [
                        [
                            'uuid' => '44444444-4444-4444-4444-444444444444',
                            'firstName' => 'From Plan 1',
                            'lastName' => 'From Plan 1',
                            'email' => 'from-plan-1@typo3.com',
                            'accepted' => false,
                            'inherited' => true,
                            'username' => 'plan1_1',
                        ],
                    ],
                ],
            ],
            'minimum' => [
                'data' => [
                    'uuid' => '00000000-0000-0000-0000-000000000000',
                    'version' => '8.7',
                    'type' => 'agency',
                    'runtimes' => [
                        [
                            'uuid' => '00000000-0000-0000-0000-000000000000',
                            'runtime' => '1-3',
                            'orderNumber' => 'GELTS123',
                            'paymentStatus' => PaymentStatus::PAID,
                        ],
                    ],
                    'owner' => 'user:max.muster',
                    'ownerData' => [
                        'title' => 'Max Muster',
                        'email' => 'max@example.com',
                    ],
                ],
            ],
        ];
    }
}
