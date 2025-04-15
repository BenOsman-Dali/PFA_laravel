<?php

return [
  'paths' => ['graphql', 'api/*', 'upload-certificat'],
  'allowed_methods' => ['*'],
  'allowed_origins' => ['http://172.20.200.11'],
  'allowed_headers' => ['*'],
  'exposed_headers' => [],
  'max_age' => 0,
  'supports_credentials' => false,
];
