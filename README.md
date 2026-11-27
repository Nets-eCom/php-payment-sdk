# Nexi Checkout PHP SDK

## Examples

Runnable development examples live in [examples](examples).

- Setup using configuration provider & api factory

```php
use NexiCheckout\Factory\HttpClientFactory;
use NexiCheckout\Factory\PaymentApiFactory;
use NexiCheckout\Factory\Provider\HttpClientConfigurationProvider;
use NexiCheckout\Model\Request\Payment;
use NexiCheckout\Model\Request\Payment\EmbeddedCheckout;
use NexiCheckout\Model\Request\Payment\ExpressCheckout;
use NexiCheckout\Model\Request\Payment\HostedCheckout;

$factory = new HttpClientFactory($psrClient, $psrFactory, $psrStreamFactory);
$provider = new HttpClientConfigurationProvider();

$api = (new PaymentApiFactory($factory, $provider))->create($secretKey, $isLiveMode);

// Hosted checkout
$hostedPayment = $api->createHostedPayment(new Payment(
    order: $order,
    checkout: new HostedCheckout(returnUrl: $returnUrl, cancelUrl: $cancelUrl, termsUrl: $termsUrl),
));

// Embedded checkout
$embeddedPayment = $api->createEmbeddedPayment(new Payment(
    order: $order,
    checkout: new EmbeddedCheckout(url: $checkoutUrl, termsUrl: $termsUrl),
));

// Express checkout
$expressPayment = $api->createExpressPayment(new Payment(
    order: $order,
    checkout: new ExpressCheckout(url: $productUrl, termsUrl: $termsUrl),
));

// Subscription related calls
$subscriptionApi = (new PaymentApiFactory($factory, $provider))->createSubscriptionApi($secretKey, $isLiveMode);

$subscriptionApi->retrieveSubscription('d079718b-ff63-45dd-947b-4950c023750f');
```

- Webhook models

```php
use NexiCheckout\Model\Webhook\WebhookBuilder;
use Psr\Http\Message\StreamInterface;

/** @var StreamInterface $request */
$payload = $request->getContents();
$result = WebhookBuilder::fromJson($payload);
```

## JavaScript SDK URLs

Use the script URL that matches your checkout type and Nexi environment.

**Live mode**

```php
use NexiCheckout\Http\UrlDictionary;

$embeddedSdkUrl = UrlDictionary::LIVE_EMBEDDED_SDK;
$expressSdkUrl = UrlDictionary::LIVE_EXPRESS_SDK;
```

**Test mode**

```php
use NexiCheckout\Http\UrlDictionary;

$embeddedSdkUrl = UrlDictionary::TEST_EMBEDDED_SDK;
$expressSdkUrl = UrlDictionary::TEST_EXPRESS_SDK;
```
