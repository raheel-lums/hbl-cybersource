<?php
return [
    'merchant_id' => getenv('CYBERSOURCE_MERCHANT_ID'),
    'api_key_id' => getenv('CYBERSOURCE_API_KEY_ID'),
    'secret_key' => getenv('CYBERSOURCE_SECRET_KEY'),
    'environment' => getenv('CYBERSOURCE_ENV') ?: 'test', // 'test' or 'production'
    'api_host' => getenv('CYBERSOURCE_ENV') === 'production' 
        ? 'https://api.cybersource.com' 
        : 'https://apitest.cybersource.com',
];