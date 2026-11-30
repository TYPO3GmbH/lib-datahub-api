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
use T3G\DatahubApiLibrary\Factory\CompanyInvitationFactory;

class CompanyInvitationFactoryTest extends TestCase
{
    #[DataProvider('factoryDataProvider')]
    public function testFactory(array $data): void
    {
        $entity = CompanyInvitationFactory::fromArray($data);
        $this->assertEquals($data['username'], $entity->getUsername());
        $this->assertEquals($data['email'], $entity->getEmail());
        $this->assertEquals($data['inviteCode'], $entity->getInviteCode());
        $this->assertEquals($data['validUntil'], $entity->getValidUntil()->format(\DateTimeInterface::ATOM));
    }

    public static function factoryDataProvider(): array
    {
        return [
            'allValuesSet' => [
                'data' => [
                    'username' => 'oelie-boelie',
                    'email' => 'oelie@boelie.nl',
                    'inviteCode' => 'knjsdgnjkdgskjgsdfjkbnlsgdfkjnbgsdf',
                    'validUntil' => '2020-02-26T00:00:00+00:00',
                    'role' => 'EMPLOYEE',
                ],
            ],
        ];
    }
}
