<?php

return [

'paths' => ['api/*', 'graphql'], // ← Add 'graphql' if not there

'allowed_methods' => ['*'],

'allowed_origins' => ['http://172.20.200.11'], // Or ['*'] for all

'allowed_headers' => ['*'],

'exposed_headers' => [],

'max_age' => 0,

'supports_credentials' => false,

];
