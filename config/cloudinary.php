<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cloudinary Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure your Cloudinary credentials. You can get these
    | from your Cloudinary dashboard at https://cloudinary.com/console
    |
    */

    'cloud_name' => env('CLOUDINARY_CLOUD_NAME', 'dsr4zuujv'),
    
    'api_key' => env('CLOUDINARY_API_KEY', '129919488861235'),
    
    'api_secret' => env('CLOUDINARY_API_SECRET', 'awUhmXJ7E2Cf8KGQmrv5A4RkF6M'),
    
    'url' => env('CLOUDINARY_URL', 'cloudinary://129919488861235:awUhmXJ7E2Cf8KGQmrv5A4RkF6M@dsr4zuujv'),
    
    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET'),
    
    'notification_url' => env('CLOUDINARY_NOTIFICATION_URL'),

    /*
    |--------------------------------------------------------------------------
    | Upload Options
    |--------------------------------------------------------------------------
    |
    | These are default options that will be used when uploading files
    |
    */

    'options' => [
        'folder' => 'floressen',
        'resource_type' => 'auto',
        'allowed_formats' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
    ],
];
