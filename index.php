<?php

/**
 * XAMPP htdocs subfolder entry point.
 * Ensures Laravel resolves subfolder base URLs (e.g. http://localhost/aplikasi-cinepolis)
 * cleanly without breaking Laragon, Vercel, or php artisan serve.
 */
require __DIR__ . '/public/index.php';