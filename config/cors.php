<?php
return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [

        'http://127.0.0.1:5173', // optional if you use 127.0.0.1
        'http://localhost:5173', // React frontend
    ],

    'allowed_headers' => ['*'],

    'supports_credentials' => true,

];
