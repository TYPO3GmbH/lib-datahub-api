<?php

declare(strict_types=1);

/*
 * This file is part of the package t3g/datahub-api-library.
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\DatahubApiLibrary\Tests\Entity;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use T3G\DatahubApiLibrary\BitMask\AddressType;
use T3G\DatahubApiLibrary\BitMask\EmailType;
use T3G\DatahubApiLibrary\Entity\Address;
use T3G\DatahubApiLibrary\Entity\Certification;
use T3G\DatahubApiLibrary\Entity\User;
use T3G\DatahubApiLibrary\Enum\CertificationStatus;
use T3G\DatahubApiLibrary\Enum\CertificationType;
use T3G\DatahubApiLibrary\Enum\MembershipType;
use T3G\DatahubApiLibrary\Factory\UserFactory;

class UserTest extends TestCase
{
    #[DataProvider('emailDataProvider')]
    public function testEmails(User $user, int $type, bool $onlyOptIn, ?string $expected): void
    {
        $this->assertEquals($expected, $user->getEmailByType($type, $onlyOptIn));
    }

    public static function emailDataProvider(): array
    {
        return [
            'primary email confirmed' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::PRIMARY,
                            'optIn' => '2020-01-01 00:00:00',
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::PRIMARY,
                true,
                'foo@bar.com',
            ],
            'primary email unconfirmed' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::PRIMARY,
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::PRIMARY,
                true,
                null,
            ],
            'billing email confirmed' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::BILLING,
                            'optIn' => '2020-01-01 00:00:00',
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::BILLING,
                true,
                'foo@bar.com',
            ],
            'billing email unconfirmed' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::BILLING,
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::BILLING,
                true,
                null,
            ],
            'voting email confirmed' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::VOTING,
                            'optIn' => '2020-01-01 00:00:00',
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::VOTING,
                true,
                'foo@bar.com',
            ],
            'voting email unconfirmed' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::VOTING,
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::VOTING,
                true,
                null,
            ],
            'primary email confirmed but ignore optIn' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::PRIMARY,
                            'optIn' => '2020-01-01 00:00:00',
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::PRIMARY,
                false,
                'foo@bar.com',
            ],
            'primary email unconfirmed but ignore optIn' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::PRIMARY,
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::PRIMARY,
                false,
                'foo@bar.com',
            ],
            'billing email confirmed but ignore optIn' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::BILLING,
                            'optIn' => '2020-01-01 00:00:00',
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::BILLING,
                false,
                'foo@bar.com',
            ],
            'billing email unconfirmed but ignore optIn' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::BILLING,
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::BILLING,
                false,
                'foo@bar.com',
            ],
            'voting email confirmed but ignore optIn' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::VOTING,
                            'optIn' => '2020-01-01 00:00:00',
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::VOTING,
                false,
                'foo@bar.com',
            ],
            'voting email unconfirmed but ignore optIn' => [
                UserFactory::fromArray([
                    'username' => 'foo',
                    'emailAddresses' => [
                        [
                            'uuid' => '12345678-1234-1234-1234-123456789012',
                            'email' => 'foo@bar.com',
                            'type' => EmailType::VOTING,
                        ],
                    ],
                    'status' => [
                        'membership' => MembershipType::BRONZE,
                        'certifications' => [],
                    ],
                ]),
                EmailType::VOTING,
                false,
                'foo@bar.com',
            ],
        ];
    }

    #[DataProvider('scheduledCertificationsDataProvider')]
    public function testGetScheduledCertifications(Certification $certification, bool $expectedToBeScheduled): void
    {
        $user = (new User())->addCertification($certification);
        $result = $user->getScheduledCertifications();

        if ($expectedToBeScheduled) {
            $this->assertArrayHasKey($certification->getType(), $result);
            $this->assertSame($certification, $result[$certification->getType()]);
        } else {
            $this->assertEmpty($result);
        }
    }

    public static function scheduledCertificationsDataProvider(): array
    {
        return [
            'exam end date in future is included' => [
                (new Certification())
                    ->setType(CertificationType::TCCD)
                    ->setStatus(CertificationStatus::SCHEDULED)
                    ->setUserExamUuid('12345678-1234-1234-1234-123456789012')
                    ->setExamEndDate(new \DateTimeImmutable('tomorrow')),
                true,
            ],
            'exam end date in past is excluded' => [
                (new Certification())
                    ->setType(CertificationType::TCCD)
                    ->setStatus(CertificationStatus::SCHEDULED)
                    ->setUserExamUuid('12345678-1234-1234-1234-123456789012')
                    ->setExamEndDate(new \DateTimeImmutable('yesterday')),
                false,
            ],
        ];
    }

    public function testGetAddressesByType(): void
    {
        $address1 = (new Address())->setType(AddressType::TYPE_DELIVERY);
        $address2 = (new Address())->setType(AddressType::TYPE_DELIVERY | AddressType::TYPE_INVOICE);
        $address3 = (new Address())->setType(AddressType::TYPE_INVOICE | AddressType::TYPE_LOCATION);
        $input = [$address1, $address2, $address3];
        $user = (new User())->setAddresses($input);

        $expectation = [$address2, $address3];
        $result = $user->getAddressesByType(AddressType::TYPE_INVOICE);

        $this->assertEquals($expectation, $result);
        $this->assertTrue(array_is_list($result));
    }
}
