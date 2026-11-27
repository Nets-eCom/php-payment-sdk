<?php

declare(strict_types=1);

namespace NexiCheckout\Model\Request\Payment;

final class ExpressCheckout extends Checkout
{
    /**
     * @param list<string> $shippingCountries
     */
    public function __construct(
        private readonly string $url,
        string $termsUrl,
        ?string $merchantTermsUrl = null,
        ?Consumer $consumer = null,
        ?bool $isAutoCharge = null,
        ?bool $merchantHandlesConsumerData = null,
        array $shippingCountries = [],
        ?Shipping $shipping = null,
        ?ConsumerType $consumerType = null,
        ?bool $isPublicDevice = null,
        ?Appearance $appearance = null,
        ?string $countryCode = null,
        ?\DateTimeInterface $expiresAt = null,
    ) {
        parent::__construct(
            $termsUrl,
            $merchantTermsUrl,
            $consumer,
            $isAutoCharge,
            $merchantHandlesConsumerData,
            $shippingCountries,
            $shipping,
            $consumerType,
            $isPublicDevice,
            $appearance,
            $countryCode,
            $expiresAt,
        );
    }

    public function jsonSerialize(): array
    {
        return array_merge(parent::jsonSerialize(), [
            'integrationType' => IntegrationTypeEnum::Express->name,
            'url' => $this->url,
        ]);
    }
}
