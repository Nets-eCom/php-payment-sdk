<?php

declare(strict_types=1);

namespace NexiCheckout\Tests\Api\Exception;

use NexiCheckout\Api\ErrorCodeEnum;
use NexiCheckout\Api\Exception\InternalErrorPaymentApiException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class InternalErrorPaymentApiExceptionTest extends TestCase
{
    public function testItPreservesTheCheckoutResponseAndHttpStatus(): void
    {
        $body = '{"code":0,"message":"Aggregate is locked","source":"internal","detail":"extra"}';
        $exception = new InternalErrorPaymentApiException($body, httpStatus: 406);

        self::assertSame(406, $exception->getCode());
        self::assertSame('Internal API error: ' . $body, $exception->getMessage());
        self::assertSame('Aggregate is locked', $exception->getInternalMessage());
        self::assertSame('internal', $exception->getSource());
        self::assertSame(ErrorCodeEnum::Unknown, $exception->getInternalCode());
    }

    #[DataProvider('errorCodes')]
    public function testItMapsTheCheckoutCode(string $body, ErrorCodeEnum $expected): void
    {
        $exception = new InternalErrorPaymentApiException($body);

        self::assertSame($expected, $exception->getInternalCode());
    }

    /**
     * @return iterable<string, array{string, ErrorCodeEnum}>
     */
    public static function errorCodes(): iterable
    {
        yield 'known' => ['{"code":"1001"}', ErrorCodeEnum::OverCharge];
        yield 'unrecognized' => ['{"code":9999}', ErrorCodeEnum::Unknown];
        yield 'nonnumeric' => ['{"code":"1001-new"}', ErrorCodeEnum::Unknown];
        yield 'missing' => ['{}', ErrorCodeEnum::Unknown];
        yield 'empty response' => ['', ErrorCodeEnum::Unknown];
    }
}
