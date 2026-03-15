# 11-2 ClickHouseService封装与数据查询

**时长**：13分钟

---

## 一、PHP连接ClickHouse（3分钟）

### 1.1 安装依赖

```bash
composer require clickhouse-db/client
```

### 1.2 配置文件

```php
<?php
// config/clickhouse.php
return [
    'host' => env('clickhouse.host', '127.0.0.1'),
    'port' => env('clickhouse.port', 8123),
    'username' => env('clickhouse.username', 'default'),
    'password' => env('clickhouse.password', ''),
    'database' => env('clickhouse.database', 'luzhi-aisoc'),
];
```

---

## 二、ClickHouseService封装（5分钟）

```php
<?php
namespace app\service;

use ClickHouseDB\Client;

class ClickHouseService
{
    protected $client;

    public function __construct()
    {
        $config = config('clickhouse');
        $this->client = new Client([
            'host' => $config['host'],
            'port' => $config['port'],
            'username' => $config['username'],
            'password' => $config['password'],
            'database' => $config['database'],
        ]);
    }

    public function query(string $sql): array
    {
        return $this->client->select($sql)->rows();
    }

    public function insert(string $table, array $columns, array $values)
    {
        return $this->client->insert($table, $values, $columns);
    }
}
```

---

## 三、数据查询适配（5分钟）

```php
// 在DataFetchService中切换数据源
if ($this->useClickHouse && $this->isLogTable($table)) {
    $data = $this->clickHouseService->query($sql);
} else {
    $data = Db::query($sql);
}
```

---

## 本节小结

- ClickHouseService封装查询、写入、批量插入
- 支持MySQL和ClickHouse切换

---

## 下节预告

下一章我们将开发前端Web控制台。
