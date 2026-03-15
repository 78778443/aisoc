# 6-2 数据查询封装：DataFetchService

**时长**：13分钟

---

## 一、服务设计（2分钟）

### 1.1 功能

```
DataFetchService负责：
1. 接收SQL列表
2. 执行SQL查询
3. 返回统一格式的结果
```

### 1.2 输入输出

```
输入：
[
    {"table": "hids_alarm", "sql": "SELECT * FROM hids_alarm WHERE ..."}
]

输出：
{
    "hids_alarm": {
        "status": "success",
        "data": [...],
        "count": 15,
        "sql": "SELECT * FROM ..."
    }
}
```

---

## 二、完整代码（8分钟）

```php
<?php
namespace app\service;

use think\facade\Db;

class DataFetchService
{
    /**
     * 批量执行SQL获取数据
     */
    public function fetch(array $sqlList): array
    {
        $result = [];

        foreach ($sqlList as $item) {
            $table = $item['table'];
            $sql = $item['sql'];

            try {
                $data = Db::query($sql);
                $result[$table] = [
                    'status' => 'success',
                    'data' => $data,
                    'count' => count($data),
                    'sql' => $sql
                ];
            } catch (\Exception $e) {
                $result[$table] = [
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                    'sql' => $sql
                ];
            }
        }

        return $result;
    }
}
```

---

## 三、错误处理（3分钟）

```php
try {
    $data = Db::query($sql);
    $result[$table] = [
        'status' => 'success',
        'data' => $data,
        'count' => count($data)
    ];
} catch (\Exception $e) {
    // 记录错误，但不中断整个流程
    $result[$table] = [
        'status' => 'failed',
        'error' => $e->getMessage()
    ];
}
```

---

## 本节小结

- DataFetchService封装数据库查询
- 支持批量执行多条SQL
- 统一的返回格式，包含状态和数据

---

## 下节预告

下一节我们将开发数据聚合服务。
