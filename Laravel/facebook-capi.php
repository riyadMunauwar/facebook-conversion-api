<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Facebook Pixel ID
    |--------------------------------------------------------------------------
    |
    | Your Facebook Pixel ID. You can find this in your Facebook Events Manager.
    |
    */
    'pixel_id' => env('FACEBOOK_PIXEL_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | Facebook Access Token
    |--------------------------------------------------------------------------
    |
    | Your Facebook Conversion API access token. Generate this from Facebook
    | Events Manager under Settings > Conversions API.
    |
    */
    'access_token' => env('FACEBOOK_CAPI_ACCESS_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Test Mode
    |--------------------------------------------------------------------------
    |
    | Enable test mode to test your events before going live. Events will
    | appear in the Test Events section of Events Manager.
    |
    */
    'test_mode' => env('FACEBOOK_CAPI_TEST_MODE', false),

    /*
    |--------------------------------------------------------------------------
    | Test Event Code
    |--------------------------------------------------------------------------
    |
    | If test mode is enabled, provide your test event code from Facebook
    | Events Manager Test Events tool.
    |
    */
    'test_event_code' => env('FACEBOOK_CAPI_TEST_EVENT_CODE', null),

    /*
    |--------------------------------------------------------------------------
    | API Version
    |--------------------------------------------------------------------------
    |
    | Facebook Graph API version to use. Default is the latest stable version.
    |
    */
    'api_version' => env('FACEBOOK_CAPI_API_VERSION', 'v21.0'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | Maximum time in seconds to wait for API response.
    |
    */
    'timeout' => env('FACEBOOK_CAPI_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Auto Populate User Data
    |--------------------------------------------------------------------------
    |
    | Automatically populate IP address, user agent, and Facebook cookies
    | from the current request.
    |
    */
    'auto_populate_user_data' => env('FACEBOOK_CAPI_AUTO_POPULATE', true),
];
