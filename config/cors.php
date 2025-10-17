<?php

return [

    'paths' => ['api/*'],  // تحديد المسارات التي يجب أن تطبق عليها CORS

    'allowed_methods' => ['*'],  // السماح بكل الطرق مثل GET, POST, PUT, DELETE, إلخ

    'allowed_origins' => ['http://localhost:3000','https://cars-bazar.netlify.app'],  // السماح بالطلب من موقع Netlify الخاص بك

    'allowed_headers' => ['*'],  // السماح بكل العناوين مثل Content-Type, Authorization, إلخ

    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];


