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
use T3G\DatahubApiLibrary\Factory\TechnicalContactFactory;

class TechnicalContactFactoryTest extends TestCase
{
    #[DataProvider('factoryDataProvider')]
    public function testFactory(array $data): void
    {
        $entity = TechnicalContactFactory::fromArray($data);
        $this->assertEquals($data['uuid'], $entity->getUuid());
        $this->assertEquals($data['firstName'], $entity->getFirstName());
        $this->assertEquals($data['lastName'], $entity->getLastName());
        $this->assertEquals($data['email'], $entity->getEmail());
        $this->assertEquals($data['accepted'], $entity->getAccepted());
        $this->assertEquals($data['inherited'], $entity->getInherited());
    }

    public static function factoryDataProvider(): array
    {
        return [
            'allValuesSet' => [
                'data' => [
                    'uuid' => '8084048d-5ce4-4727-9f4e-764ff07fa8a0',
                    'firstName' => 'Baz',
                    'lastName' => 'Bencer',
                    'email' => 'baz@bencer.dev',
                    'accepted' => true,
                    'inherited' => true,
                ],
            ],
        ];
    }
}
