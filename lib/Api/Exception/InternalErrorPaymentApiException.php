<?php

declare(strict_types=1);

namespace NexiCheckout\Api\Exception;

use NexiCheckout\Api\ErrorCodeEnum;

class InternalErrorPaymentApiException extends PaymentApiException
{
    private readonly ErrorCodeEnum $internalCode;

    private readonly string $internalMessage;

    private readonly string $source;

    /**
     * @throws \JsonException
     */
    public function __construct(
        string $contents,
        ?\Throwable $previous = null,
        int $httpStatus = 0
    ) {
        parent::__construct(\sprintf('Internal API error: %s', $contents), $httpStatus, $previous);

        $error = $contents === '' ? [] : json_decode($contents, true, 512, \JSON_THROW_ON_ERROR);
        $code = filter_var($error['code'] ?? null, FILTER_VALIDATE_INT);
        $this->internalCode = ($code === false ? null : ErrorCodeEnum::tryFrom($code)) ?? ErrorCodeEnum::Unknown;
        $this->internalMessage = is_string($error['message'] ?? null) ? $error['message'] : '';
        $this->source = is_string($error['source'] ?? null) ? $error['source'] : '';
    }

    public function getInternalMessage(): string
    {
        return $this->internalMessage;
    }

    public function getInternalCode(): ErrorCodeEnum
    {
        return $this->internalCode;
    }

    public function getSource(): string
    {
        return $this->source;
    }
}
