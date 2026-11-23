<?php

declare(strict_types=1);

namespace Siganushka\ApiFactory\Alipay\Tests\Exception;

use PHPUnit\Framework\TestCase;
use Siganushka\ApiFactory\Alipay\Exception\InvalidSignatureException;

class InvalidSignatureExceptionTest extends TestCase
{
    public function testAll(): void
    {
        $exception = new InvalidSignatureException('test_signature', ['foo' => 'bar']);

        static::assertSame('Invalid signature.', $exception->getMessage());
        static::assertSame('test_signature', $exception->getSignature());
        static::assertSame(['foo' => 'bar'], $exception->getData());
    }
}
