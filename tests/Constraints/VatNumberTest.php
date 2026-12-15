<?php

declare(strict_types=1);

namespace Tests\Prometee\VIESClientBundle\Constraints;

use PHPUnit\Framework\TestCase;
use Prometee\VIESClientBundle\Constraints\VatNumber;
use Symfony\Component\Validator\Mapping\ClassMetadata;
use Symfony\Component\Validator\Mapping\Loader\XmlFileLoader;

class VatNumberTest extends TestCase
{
    public function testDefaults(): void
    {
        $constraint = new VatNumber();

        self::assertSame('prometee_vies_client.vat_number.invalid', $constraint->message);
        self::assertSame(['Default'], $constraint->groups);
        self::assertNull($constraint->payload);
    }

    public function testNamedArguments(): void
    {
        $constraint = new VatNumber(message: 'myMessage', groups: ['custom'], payload: 'payload');

        self::assertSame('myMessage', $constraint->message);
        self::assertSame(['custom'], $constraint->groups);
        self::assertSame('payload', $constraint->payload);
    }

    public function testXmlMappingWithNamedOptions(): void
    {
        $metadata = new ClassMetadata(VatNumberMappingFixture::class);
        $loader = new XmlFileLoader(__DIR__ . '/fixtures/vat_number.xml');

        self::assertTrue($loader->loadClassMetadata($metadata));
        [$constraint] = $metadata->getPropertyMetadata('vatNumber')[0]->getConstraints();

        self::assertInstanceOf(VatNumber::class, $constraint);
        self::assertSame('Custom VAT message', $constraint->message);
        self::assertSame(['custom'], $constraint->groups);
    }
}

final class VatNumberMappingFixture
{
    public string $vatNumber;
}
