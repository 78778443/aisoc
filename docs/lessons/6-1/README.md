# 6-1 SQL自动生成：SqlGeneratorService

**时长**：12分钟

---

## 一、SQL生成设计（3分钟）

### 1.1 输入输出

```
输入（意图识别结果）：
{
    "tables": ["hids_alarm"],
    "query_target": "暴力破解事件",
    "filter_conditions": "告警类型为暴力破解"
}

输出（SQL列表）：
[
    {
        "table": "hids_alarm",
        "sql": "SELECT * FROM hids_alarm WHERE occur_time >= DATE_SUB(NOW(), INTERVAL 7 DAY) LIMIT 1000"
    }
]
```

### 1.2 生成规则

```
1. 从元数据获取字段列表
2. 添加时间范围条件（默认7天）
3. 添加过滤条件
4. 添加LIMIT限制
```

---

## 二、时间字段映射（3分钟）

```php
// 每个表的时间字段
protected $timeFieldMap = [
    'hids_asset' => 'create_time',
    'hids_alarm' => 'occur_time',
    'hids_vulnerability' => 'discover_time',
    'hids_baseline' => 'check_time',
    'waf_attack_event' => 'occur_time',
    'nids_attack_event' => 'occur_time',
    'nids_five_tuple' => 'start_time',
    'nids_outbound_domain' => 'last_time',
    'honeypot_log' => 'occur_time',
];
```

---

## 三、完整代码（6分钟）

```php
<?php
namespace app\service;

use app\model\DatasourceMetadata;

class SqlGeneratorService
{
    public function generate(array $intent): array
    {
        $tables = $intent['tables'] ?? [];
        $filterConditions = $intent['filter_conditions'] ?? '';

        $sqlList = [];

        foreach ($tables as $table) {
            $metadata = DatasourceMetadata::where('table_name', $table)->find();
            if (!$metadata) continue;

            $sql = $this->buildSql($table, $metadata, $filterConditions);
            $sqlList[] = ['table' => $table, 'sql' => $sql];
        }

        return $sqlList;
    }

    protected function buildSql(string $table, $metadata, string $filter): string
    {
        $fields = array_column($metadata['fields'], 'name');
        $selectFields = implode(', ', $fields);

        $sql = "SELECT {$selectFields} FROM {$table}";

        // 时间条件
        $timeField = $this->getTimeField($table);
        if ($timeField) {
            $sql .= " WHERE {$timeField} >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        }

        // TODO: 根据filter添加更多条件

        $sql .= " LIMIT 1000";
        return $sql;
    }

    protected function getTimeField(string $table): string
    {
        $map = [
            'hids_alarm' => 'occur_time',
            'hids_vulnerability' => 'discover_time',
            // ...
        ];
        return $map[$table] ?? '';
    }
}
```

---

## 本节小结

- SqlGeneratorService根据意图生成SQL
- 从元数据获取字段信息
- 自动添加时间范围和LIMIT

---

## 下节预告

下一节我们将开发DataFetchService。
