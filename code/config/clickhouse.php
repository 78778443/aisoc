<?php
return [
    'host' => env('CLICKHOUSE_HOST', '127.0.0.1'),
    'port' => env('CLICKHOUSE_PORT', '9000'),
    'database' => env('CLICKHOUSE_DATABASE', 'luzhi-aisoc'),
    'username' => env('CLICKHOUSE_USER', 'root'),
    'password' => env('CLICKHOUSE_PASSWORD', ''),
];
