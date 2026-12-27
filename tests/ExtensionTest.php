<?php

declare(strict_types=1);

namespace HiTechCloud\Paymenter\Extension\Tests;

use HiTechCloud\Paymenter\Testing\ServerTestCase;
use Paymenter\Extensions\Servers\HiTechCloudLicenses\HiTechCloudLicenses;

final class ExtensionTest extends ServerTestCase
{
    protected function extensionClass(): string
    {
        return HiTechCloudLicenses::class;
    }

    public function testMetadata(): void
    {
        $attr = (new \ReflectionClass(HiTechCloudLicenses::class))->getAttributes(\App\Attributes\ExtensionMeta::class)[0]->newInstance();
        self::assertSame('HiTechCloud Software Licenses', $attr->name);
        self::assertSame('licenses', HiTechCloudLicenses::GROUP);
    }
}
