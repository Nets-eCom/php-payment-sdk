<?php

declare(strict_types=1);

namespace NexiCheckout\Model\Result\Payment;

use NexiCheckout\Model\Result\PaymentResult;
use NexiCheckout\Model\Shared\JsonDeserializeInterface;
use NexiCheckout\Model\Shared\JsonDeserializeTrait;

final class PaymentWithExpressCheckoutResult extends PaymentResult implements JsonDeserializeInterface
{
    use JsonDeserializeTrait;

    public function __construct(
        string $paymentId,
        private readonly ?\DateTimeInterface $expiresAt = null,
    ) {
        parent::__construct($paymentId);
    }

    public function getExpiresAt(): ?\DateTimeInterface
    {
        return $this->expiresAt;
    }

    public static function fromJson(string $string): self
    {
        $vars = self::jsonDeserializeToClassVars($string);

        if (isset($vars['expiresAt'])) {
            $vars['expiresAt'] = new \DateTimeImmutable($vars['expiresAt']);
        }

        return new self(...$vars);
    }
}
