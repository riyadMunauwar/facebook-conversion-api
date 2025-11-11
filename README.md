[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/php-%3E%3D8.0-blue.svg)](https://php.net)
[![Packagist](https://img.shields.io/badge/packagist-devriyad%2Ffacebook--conversion--api-orange)](https://packagist.org/packages/devriyad/facebook-conversion-api)

A production-grade, type-safe PHP library for Facebook Conversion API (Server-Side Tracking). Built with clean architecture, following SOLID principles and PHP best practices.

**Created by [Riyad Munauwar](https://github.com/devriyad)** - Full-Stack Developer & Entrepreneur

---

## 🚀 Features

✅ **Complete Facebook CAPI Support** - All standard e-commerce events + custom events  
✅ **Type-Safe PHP 8.0+** - Strict typing throughout the entire codebase  
✅ **Laravel Integration** - Service provider, facade, auto-configuration out of the box  
✅ **Standalone Usage** - Works in any PHP project without dependencies  
✅ **Clean Architecture** - SOLID principles, DRY, immutable value objects  
✅ **Comprehensive Error Handling** - Custom exceptions with detailed validation  
✅ **Auto User Data Population** - IP, User Agent, Facebook cookies auto-detected  
✅ **Test Mode Support** - Built-in testing before production deployment  
✅ **Event Deduplication** - Automatic unique event ID generation  
✅ **Security First** - Automatic PII hashing with SHA-256  

---

## 📦 Installation

Install via Composer:

```bash
composer require devriyad/facebook-conversion-api
```

### Requirements

- PHP 8.0 or higher
- ext-json
- ext-curl

---

## 🎯 Quick Start

### Standalone PHP Usage

```php
<?php

require 'vendor/autoload.php';

use Riyad\FacebookConversionApi\Config\Config;
use Riyad\FacebookConversionApi\FacebookConversionApi;
use Riyad\FacebookConversionApi\Events\PurchaseEvent;
use Riyad\FacebookConversionApi\ValueObjects\UserData;
use Riyad\FacebookConversionApi\ValueObjects\CustomData;

// 1. Configure the API
$config = new Config(
    accessToken: 'YOUR_ACCESS_TOKEN',
    pixelId: 'YOUR_PIXEL_ID'
);

$api = new FacebookConversionApi($config);

// 2. Create user data
$userData = (new UserData())
    ->setEmail('customer@example.com')
    ->setPhone('+8801712345678')
    ->setFirstName('John')
    ->setLastName('Doe')
    ->setCity('Dhaka')
    ->setCountry('BD')
    ->setClientIpAddress($_SERVER['REMOTE_ADDR'])
    ->setClientUserAgent($_SERVER['HTTP_USER_AGENT']);

// 3. Create purchase event
$event = (new PurchaseEvent())
    ->setUserData($userData)
    ->setEventSourceUrl('https://example.com/checkout/success');

// 4. Add custom data
$customData = (new CustomData())
    ->setValue(2500.00)
    ->setCurrency('BDT')
    ->setOrderId('ORD-12345')
    ->setContentIds(['prod_1', 'prod_2'])
    ->setNumItems(2);

$event->setCustomData($customData);

// 5. Send event to Facebook
try {
    $response = $api->sendEvent($event);
    echo "✅ Event sent successfully!\n";
    print_r($response);
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
```

---

### Laravel Integration

#### Step 1: Install Package

```bash
composer require devriyad/facebook-conversion-api
```

The service provider will be automatically registered.

#### Step 2: Publish Configuration

```bash
php artisan vendor:publish --tag=facebook-capi-config
```

This creates `config/facebook-capi.php`.

#### Step 3: Configure Environment Variables

Add to your `.env` file:

```env
FACEBOOK_PIXEL_ID=your_pixel_id_here
FACEBOOK_CAPI_ACCESS_TOKEN=your_access_token_here
FACEBOOK_CAPI_TEST_MODE=false
FACEBOOK_CAPI_TEST_EVENT_CODE=
FACEBOOK_CAPI_API_VERSION=v21.0
FACEBOOK_CAPI_TIMEOUT=30
FACEBOOK_CAPI_AUTO_POPULATE=true
```

#### Step 4: Use in Your Controllers

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Riyad\FacebookConversionApi\Laravel\Facades\FacebookCAPI;
use Riyad\FacebookConversionApi\Events\PurchaseEvent;
use Riyad\FacebookConversionApi\ValueObjects\CustomData;

class CheckoutController extends Controller
{
    public function completed(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        
        // Create purchase event
        $event = new PurchaseEvent();
        
        // User data is auto-populated (IP, User Agent, cookies)
        // Add additional user information
        $event->getUserData()
            ->setEmail($order->customer_email)
            ->setPhone($order->customer_phone)
            ->setFirstName($order->customer_first_name)
            ->setLastName($order->customer_last_name)
            ->setCity($order->city)
            ->setCountry($order->country)
            ->setExternalId((string) $order->customer_id);
        
        // Set event source URL
        $event->setEventSourceUrl(url()->current());
        
        // Add purchase details
        $customData = (new CustomData())
            ->setValue($order->total)
            ->setCurrency('BDT')
            ->setOrderId($order->order_number)
            ->setContentIds($order->items->pluck('product_id')->toArray())
            ->setContents($order->items->map(fn($item) => [
                'id' => $item->product_id,
                'quantity' => $item->quantity,
                'item_price' => $item->price
            ])->toArray())
            ->setNumItems($order->items->count());
        
        $event->setCustomData($customData);
        
        // Send to Facebook
        try {
            FacebookCAPI::sendEvent($event);
        } catch (\Exception $e) {
            \Log::error('Facebook CAPI Error: ' . $e->getMessage());
        }
        
        return view('checkout.success', compact('order'));
    }
}
```

---

## 📚 Available Events

### Standard E-commerce Events

```php
use Riyad\FacebookConversionApi\Events\StandardEvents;

// Browsing
new PageViewEvent();
new ViewContentEvent();
new SearchEvent();

// Shopping Cart
new AddToCartEvent();
new AddToWishlistEvent();

// Checkout Flow
new InitiateCheckoutEvent();
new AddPaymentInfoEvent();
new PurchaseEvent(); // Requires value + currency

// Lead Generation
new LeadEvent();
new CompleteRegistrationEvent();
```

### Custom Events

Create your own custom events:

```php
use Riyad\FacebookConversionApi\Events\CustomEvent;

$event = new CustomEvent('ProductReviewed');
$event->setUserData($userData);
$event->setEventSourceUrl('https://example.com/reviews/123');

$customData = (new CustomData())
    ->setContentId('product_123')
    ->setContentName('Premium Headphones')
    ->setValue(5); // 5-star rating

$event->setCustomData($customData);
$api->sendEvent($event);
```

---

## 💡 Advanced Usage

### Batch Event Sending

Send multiple events in a single API request:

```php
$viewEvent = new ViewContentEvent();
$viewEvent->setUserData($userData);
$viewEvent->setEventSourceUrl('https://example.com/product/123');

$addToCartEvent = new AddToCartEvent();
$addToCartEvent->setUserData($userData);
$addToCartEvent->getCustomData()->setValue(99.99)->setCurrency('BDT');

// Send both events together
$api->sendEvents([$viewEvent, $addToCartEvent]);
```

### Default User Data (Laravel)

Set common user data once, automatically merged with all events:

```php
use Riyad\FacebookConversionApi\ValueObjects\UserData;
use Riyad\FacebookConversionApi\Laravel\Facades\FacebookCAPI;

// In a middleware or service provider
$defaultUserData = (new UserData())
    ->setClientIpAddress(request()->ip())
    ->setClientUserAgent(request()->userAgent());

if ($user = auth()->user()) {
    $defaultUserData
        ->setEmail($user->email)
        ->setExternalId((string) $user->id);
}

FacebookCAPI::setDefaultUserData($defaultUserData);

// Now all subsequent events will include this data automatically
```

### Test Mode

Test your events before going live:

```php
$config = new Config(
    accessToken: 'YOUR_TOKEN',
    pixelId: 'YOUR_PIXEL_ID',
    testMode: true,
    testEventCode: 'TEST12345' // Get from Facebook Events Manager
);

$api = new FacebookConversionApi($config);

// Events will appear in Test Events section of Facebook Events Manager
```

### Custom Event IDs for Deduplication

Prevent duplicate event tracking:

```php
$event = new PurchaseEvent();
$event->setEventId('order_' . $orderId); // Use same ID across client & server

// Facebook will deduplicate events with matching event_id within 48 hours
```

---

## 🛠️ Complete E-commerce Flow Example

### Product Page View

```php
use Riyad\FacebookConversionApi\Events\ViewContentEvent;

$event = (new ViewContentEvent())
    ->setUserData($userData)
    ->setEventSourceUrl('https://foodma.com/product/biryani-special');

$event->getCustomData()
    ->setContentIds(['product_123'])
    ->setContentName('Chicken Biryani Special')
    ->setContentCategory('Food > Main Course')
    ->setValue(450.00)
    ->setCurrency('BDT')
    ->setContentType('product');

$api->sendEvent($event);
```

### Add to Cart

```php
use Riyad\FacebookConversionApi\Events\AddToCartEvent;

$event = (new AddToCartEvent())
    ->setUserData($userData)
    ->setEventSourceUrl('https://foodma.com/cart');

$event->getCustomData()
    ->setContentIds(['product_123'])
    ->setContentName('Chicken Biryani Special')
    ->setValue(450.00)
    ->setCurrency('BDT')
    ->setNumItems(1);

$api->sendEvent($event);
```

### Initiate Checkout

```php
use Riyad\FacebookConversionApi\Events\InitiateCheckoutEvent;

$event = (new InitiateCheckoutEvent())
    ->setUserData($userData)
    ->setEventSourceUrl('https://foodma.com/checkout');

$event->getCustomData()
    ->setValue(485.00) // Cart total + delivery
    ->setCurrency('BDT')
    ->setContentIds(['product_123', 'product_456'])
    ->setNumItems(2);

$api->sendEvent($event);
```

### Purchase Completed

```php
use Riyad\FacebookConversionApi\Events\PurchaseEvent;

$event = (new PurchaseEvent())
    ->setUserData($userData)
    ->setEventSourceUrl('https://foodma.com/order/success');

$event->getCustomData()
    ->setValue(485.00)
    ->setCurrency('BDT')
    ->setOrderId('FOODMA-2024-98765')
    ->setContentIds(['product_123', 'product_456'])
    ->setContents([
        ['id' => 'product_123', 'quantity' => 1, 'item_price' => 450],
        ['id' => 'product_456', 'quantity' => 1, 'item_price' => 35]
    ])
    ->setNumItems(2);

$api->sendEvent($event);
```

---

## ⚠️ Error Handling

```php
use Riyad\FacebookConversionApi\Exceptions\ValidationException;
use Riyad\FacebookConversionApi\Exceptions\ApiException;
use Riyad\FacebookConversionApi\Exceptions\FacebookConversionApiException;

try {
    $api->sendEvent($event);
} catch (ValidationException $e) {
    // Validation errors (missing required fields, invalid data)
    Log::error('CAPI Validation Error: ' . $e->getMessage());
    // Don't retry - fix the data
} catch (ApiException $e) {
    // API communication errors (network, timeout, Facebook errors)
    Log::error('CAPI API Error: ' . $e->getMessage());
    // Consider retry logic with exponential backoff
} catch (FacebookConversionApiException $e) {
    // Other Facebook CAPI exceptions
    Log::error('CAPI Error: ' . $e->getMessage());
} catch (\Exception $e) {
    // Unexpected errors
    Log::critical('Unexpected Error: ' . $e->getMessage());
}
```

---

## 🔒 Security & Privacy

### Automatic PII Hashing

All Personally Identifiable Information (PII) is automatically hashed using SHA-256 before sending to Facebook:

- Email addresses
- Phone numbers
- First and last names
- City, state, zip code
- Country
- External ID

```php
$userData->setEmail('john@example.com'); 
// Automatically hashed: a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3
```

### Data That Is NOT Hashed

- IP Address
- User Agent
- Facebook Browser ID (_fbp cookie)
- Facebook Click ID (_fbc cookie)

---

## 📖 API Reference

### Config Class

```php
new Config(
    string $accessToken,      // Required: Facebook CAPI access token
    string $pixelId,          // Required: Facebook Pixel ID
    bool $testMode = false,   // Optional: Enable test mode
    ?string $testEventCode = null,  // Optional: Test event code
    int $timeout = 30,        // Optional: Request timeout in seconds
    string $apiVersion = 'v21.0'  // Optional: Facebook Graph API version
);
```

### UserData Methods

```php
$userData = new UserData();
$userData->setEmail(string $email): self
$userData->setPhone(string $phone): self
$userData->setFirstName(string $firstName): self
$userData->setLastName(string $lastName): self
$userData->setCity(string $city): self
$userData->setState(string $state): self
$userData->setZipCode(string $zipCode): self
$userData->setCountry(string $country): self
$userData->setExternalId(string $externalId): self
$userData->setClientIpAddress(string $ip): self
$userData->setClientUserAgent(string $userAgent): self
$userData->setFbp(string $fbp): self  // Facebook Browser ID
$userData->setFbc(string $fbc): self  // Facebook Click ID
```

### CustomData Methods

```php
$customData = new CustomData();
$customData->setValue(float $value): self
$customData->setCurrency(string $currency): self
$customData->setContentName(string $name): self
$customData->setContentCategory(string $category): self
$customData->setContentIds(array $ids): self
$customData->setContents(array $contents): self
$customData->setContentType(string $type): self
$customData->setOrderId(string $orderId): self
$customData->setPredictedLtv(string $ltv): self
$customData->setNumItems(int $numItems): self
$customData->setSearchString(string $searchString): self
$customData->setStatus(string $status): self
```

### Event Methods

```php
$event->setEventTime(int $timestamp): self
$event->setEventSourceUrl(string $url): self
$event->setActionSource(string $source): self  // Default: 'website'
$event->setUserData(UserData $userData): self
$event->setCustomData(CustomData $customData): self
$event->setEventId(string $eventId): self
$event->getUserData(): UserData
$event->getCustomData(): CustomData
```

---

## 🧪 Testing

Create a `tests/` directory and add your PHPUnit tests:

```php
<?php

namespace Riyad\FacebookConversionApi\Tests;

use PHPUnit\Framework\TestCase;
use Riyad\FacebookConversionApi\Config\Config;
use Riyad\FacebookConversionApi\FacebookConversionApi;

class FacebookConversionApiTest extends TestCase
{
    public function testConfigInitialization()
    {
        $config = new Config('token', 'pixel123');
        
        $this->assertEquals('token', $config->getAccessToken());
        $this->assertEquals('pixel123', $config->getPixelId());
    }
    
    // Add more tests...
}
```

Run tests:

```bash
vendor/bin/phpunit
```

---

## 🌟 Real-World Use Cases

### E-commerce (Foodma, Deliva)

Track the complete customer journey from browsing to purchase.

### Lead Generation

```php
use Riyad\FacebookConversionApi\Events\LeadEvent;

$event = (new LeadEvent())
    ->setUserData($userData)
    ->setEventSourceUrl('https://example.com/contact');

$event->getCustomData()
    ->setContentName('Contact Form Submission')
    ->setValue(0); // Can be set for lead quality scoring

FacebookCAPI::sendEvent($event);
```

### User Registration

```php
use Riyad\FacebookConversionApi\Events\CompleteRegistrationEvent;

$event = (new CompleteRegistrationEvent())
    ->setUserData($userData)
    ->setEventSourceUrl('https://example.com/register/success');

$event->getCustomData()
    ->setStatus('completed')
    ->setContentName('User Registration');

FacebookCAPI::sendEvent($event);
```

---

## 📂 Folder Structure

```
devriyad/facebook-conversion-api/
├── src/
│   ├── Config/
│   │   └── Config.php
│   ├── Exceptions/
│   │   ├── FacebookConversionApiException.php
│   │   ├── ValidationException.php
│   │   └── ApiException.php
│   ├── ValueObjects/
│   │   ├── UserData.php
│   │   └── CustomData.php
│   ├── Events/
│   │   ├── Event.php
│   │   ├── CustomEvent.php
│   │   ├── PageViewEvent.php
│   │   ├── ViewContentEvent.php
│   │   ├── SearchEvent.php
│   │   ├── AddToCartEvent.php
│   │   ├── AddToWishlistEvent.php
│   │   ├── InitiateCheckoutEvent.php
│   │   ├── AddPaymentInfoEvent.php
│   │   ├── PurchaseEvent.php
│   │   ├── LeadEvent.php
│   │   └── CompleteRegistrationEvent.php
│   ├── Client/
│   │   └── HttpClient.php
│   ├── Laravel/
│   │   ├── FacebookConversionApiServiceProvider.php
│   │   │   FacebookCAPI.php
│   │   |   facebook-capi.php
│   └── FacebookConversionApi.php
├── tests/
├── .gitignore
├── composer.json
├── LICENSE
└── README.md
```

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Author

**Riyad Munauwar**
- Email: riyadmunauwar@gmail.com
- GitHub: [@devriyad](https://github.com/devriyad)
- Founder & CEO of Giosoft, Foodma, Deliva, Gio Courier

---

## 🙏 Acknowledgments

- Facebook Marketing API Documentation
- PHP Community for best practices
- Laravel Community for framework integration patterns

---

## 📞 Support

For issues, questions, or feature requests:
- Open an issue on [GitHub](https://github.com/devriyad/facebook-conversion-api/issues)
- Email: riyadmunauwar@gmail.com

---

**Built with ❤️ by Riyad Munauwar**