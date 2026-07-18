<?php

namespace JordJD\LaravelAddresses\Tests;

use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use InvalidArgumentException;
use JordJD\LaravelAddresses\Models\Address;
use JordJD\LaravelAddresses\Support\AddressModel;
use JordJD\LaravelAddresses\Traits\HasAddress;
use JordJD\LaravelAddresses\Traits\HasAddresses;
use PHPUnit\Framework\TestCase;

class AddressModelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $container = new Container();
        $container->instance('config', new Repository());
        Container::setInstance($container);
    }

    protected function tearDown(): void
    {
        Container::setInstance(null);

        parent::tearDown();
    }

    public function testDefaultModelIsUsedWhenConfigHasNotBeenPublished(): void
    {
        $this->assertSame(Address::class, AddressModel::className());
    }

    public function testConfiguredModelIsUsedByBothRelationshipTraits(): void
    {
        config()->set('addresses.model', CustomAddress::class);

        $single = new SingleAddressOwner();
        $multiple = new MultipleAddressOwner();

        $this->assertSame(
            [CustomAddress::class, 'addressable'],
            $single->address()
        );
        $this->assertSame(
            [CustomAddress::class, 'addressable'],
            $multiple->addresses()
        );
    }

    public function testConfiguredModelMustExtendThePackageModel(): void
    {
        config()->set('addresses.model', \stdClass::class);

        $this->expectException(InvalidArgumentException::class);

        AddressModel::className();
    }

    public function testCountrySpecificValidationIsSkippedWhenCountryValidationIsDisabled(): void
    {
        config()->set('addresses.validation.country-code', false);

        $address = new Address();
        $address->validate();

        $this->assertTrue(true);
    }
}

class CustomAddress extends Address
{
}

class SingleAddressOwner
{
    use HasAddress;

    public function morphOne($related, $name)
    {
        return [$related, $name];
    }
}

class MultipleAddressOwner
{
    use HasAddresses;

    public function morphMany($related, $name)
    {
        return [$related, $name];
    }
}
