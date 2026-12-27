<?php

return [
    /*
     * true лише під час `php artisan site:export`: форма тоді працює через функцію Netlify,
     * а не через Laravel.
     */
    'static' => false,

    /* JSON-копія контенту. Лежить у git, з неї збирається сайт на GitHub Actions. */
    'content_path' => base_path('content'),

    /* Картинки проєктів, завантажені з адмінки. Теж лежать у git. */
    'uploads_path' => public_path('uploads/projects'),

    /* Бот, який надсилає вам повідомлення з форми. Ключі лише в .env, не в git. */
    'telegram' => [
        'token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
    ],

    /* Куди складається готовий статичний сайт. */
    'export_path' => base_path('dist'),
];
