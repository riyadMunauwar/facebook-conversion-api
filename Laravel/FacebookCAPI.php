<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\Laravel;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Riyad\FacebookConversionApi\FacebookConversionApi setDefaultUserData(\Riyad\FacebookConversionApi\ValueObjects\UserData $userData)
 * @method static array sendEvent(\Riyad\FacebookConversionApi\Events\Event $event)
 * @method static array sendEvents(array $events)
 *
 * @see \Riyad\FacebookConversionApi\FacebookConversionApi
 */
final class FacebookCAPI extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Riyad\FacebookConversionApi\FacebookConversionApi::class;
    }
}