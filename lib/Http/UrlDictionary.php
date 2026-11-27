<?php

declare(strict_types=1);

namespace NexiCheckout\Http;

class UrlDictionary
{
    public const LIVE_CHECKOUT_URL = 'https://api.dibspayment.eu';

    public const TEST_CHECKOUT_URL = 'https://test.api.dibspayment.eu';

    public const LIVE_EMBEDDED_SDK = self::LIVE_SDK_BASE_URL . self::EMBEDDED_SDK_PATH;

    public const TEST_EMBEDDED_SDK = self::TEST_SDK_BASE_URL . self::EMBEDDED_SDK_PATH;

    public const LIVE_EXPRESS_SDK = self::LIVE_SDK_BASE_URL . self::EXPRESS_SDK_PATH;

    public const TEST_EXPRESS_SDK = self::TEST_SDK_BASE_URL . self::EXPRESS_SDK_PATH;

    private const LIVE_SDK_BASE_URL = 'https://checkout.dibspayment.eu';

    private const TEST_SDK_BASE_URL = 'https://test.checkout.dibspayment.eu';

    private const EMBEDDED_SDK_PATH = '/v1/checkout.js?v=1';

    private const EXPRESS_SDK_PATH = '/express/sdk.js';
}
