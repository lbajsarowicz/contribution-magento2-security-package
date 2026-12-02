<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaResendConfirmationEmail\Test\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Guard against the module requiring the Customer GraphQL package.
 */
class ComposerTest extends TestCase
{
    #[Test]
    public function graphqlPackageIsNotRequired(): void
    {
        $manifest = json_decode(
            file_get_contents(__DIR__ . '/../../composer.json'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        foreach (array_keys($manifest['require']) as $package) {
            self::assertStringEndsNotWith('/module-customer-graph-ql', $package);
        }
    }
}
