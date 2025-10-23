<?php

protected $middlewareGroups = [
    'web' => [
        // ... other middleware
        \App\Http\Middleware\LanguageMiddleware::class,
    ],
];