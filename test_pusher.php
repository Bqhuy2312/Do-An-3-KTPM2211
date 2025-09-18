<?php

require __DIR__ . '/vendor/autoload.php';

// Nạp Laravel bootstrap để env() hoạt động
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pusher = new Pusher\Pusher(
    env('PUSHER_APP_KEY'),
    env('PUSHER_APP_SECRET'),
    env('PUSHER_APP_ID'),
    ['cluster' => env('PUSHER_APP_CLUSTER'), 'useTLS' => true]
);

$pusher->trigger('orders', 'order.created', ['message' => 'Test từ Laravel']);
echo "Event sent\n";