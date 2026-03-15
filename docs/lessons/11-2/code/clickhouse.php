<?php
// ClickHouse配置文件
return [
    'host' => env('clickhouse.host', ''),
    'port' => env('clickhouse.port', 8123),
    'username' => env('clickhouse.username', 'default'),
    'password' => env('clickhouse.password', ''),
    'database' => env('clickhouse.database', 'luzhi-aisoc'),
];
