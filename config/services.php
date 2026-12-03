<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

    'mercadopago' => [
        'public_key' => env('MERCADOPAGO_PUBLIC_KEY'),
        'access_token' => env('MERCADOPAGO_ACCESS_TOKEN'),
    ],

    // Proveedor de imágenes para "Crear con IA" en /anunciar: "cloudflare" (gratis) u "openai" (de paga).
    'imagen_proveedor' => env('IMAGEN_PROVEEDOR', 'cloudflare'),

    'cloudflare' => [
        'account_id' => env('CLOUDFLARE_ACCOUNT_ID'),
        'token' => env('CLOUDFLARE_AI_TOKEN'),
    ],

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        // Apaga el moderador automático sin tener que borrar código,
        // por si algún día hay que desactivarlo rápido en producción.
        'moderacion_activa' => env('OPENAI_MODERACION_ACTIVA', true),

        // Revisión de imágenes de identidad (INE / selfie / foto de perfil).
        // Apaga toda la revisión de contenido (quedan solo las comprobaciones del archivo).
        'validar_documentos' => env('OPENAI_VALIDAR_DOCUMENTOS', true),
        // true = si no se puede revisar la imagen, NO se acepta (recomendado).
        // false = se deja pasar y el administrador la revisa a mano.
        'validacion_estricta' => env('OPENAI_VALIDACION_ESTRICTA', true),
        // Solo si usas VALIDADOR_IMAGENES=openai (de paga).
        'vision_model' => env('OPENAI_VISION_MODEL', 'gpt-4o-mini'),
    ],

    // Lectura de la INE con OCR (gratis). La llave va en el .env, nunca aquí.
    'ocrspace' => [
        'key' => env('OCRSPACE_API_KEY'),
    ],

    // 'ocr' (gratis, por defecto) o 'openai' (IA con visión, de paga).
    'validador_imagenes' => env('VALIDADOR_IMAGENES', 'ocr'),

];
