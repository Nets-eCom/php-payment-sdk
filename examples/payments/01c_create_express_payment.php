<?php

/**
 * Create a payment for the Express widget on a product page.
 *
 * https://developer.nexigroup.com/nexi-checkout/en-EU/docs/express-buttons-in-product-page/#content
 */

declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../functions.php';

use NexiCheckout\Model\Request\Payment;
use NexiCheckout\Model\Request\Payment\ExpressCheckout;

$secretKey = exampleEnv('NEXI_SECRET_KEY') ?? 'your-test-secret-key';
$liveMode = exampleEnv('NEXI_LIVE_MODE') === 'true';
$checkoutUrl = exampleEnv('NEXI_CHECKOUT_URL') ?? 'https://shop.example.com/products/example';
$termsUrl = exampleEnv('NEXI_TERMS_URL') ?? 'https://shop.example.com/terms';

$paymentApi = exampleCreatePaymentApiFactory()->create($secretKey, $liveMode);
$payment = $paymentApi->createExpressPayment(new Payment(
    order: exampleCreateOrder(),
    checkout: new ExpressCheckout(url: $checkoutUrl, termsUrl: $termsUrl),
    myReference: 'sdk-example-' . bin2hex(random_bytes(4)),
));

exampleWriteLine('Express payment created. Pass this payment ID to Easy().renderExpress() on your product page:', 'green');
exampleWriteLine('Payment ID: ' . $payment->getPaymentId(), 'yellow');
