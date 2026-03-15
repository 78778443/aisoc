# 7-1 数据聚合与LLM安全分析

**时长**：15分钟

---

## 一、数据聚合设计（3分钟）

### 1.1 为什么需要聚合？

```
原始数据来自多个表：
- hids_alarm: 15条告警
- waf_attack_event: 10条攻击
- nids_attack_event: 8条事件

需要：
1. 统一格式
2. 汇总统计
3. 提取关键信息给LLM分析
```

### 1.2 聚合结构

```json
{
    "query_target": "暴力破解事件",
    "summary": {
        "hids_alarm": "15条数据",
        "total": "15条数据"
    },
    "detail_data": {
        "hids_alarm": { ... }
    }
}
```

---

## 二、DataAggregateService代码（5分钟）

```php
<?php
namespace app\service;

class DataAggregateService
{
    public function aggregate(array $rawData, string $queryTarget): array
    {
        $aggregated = [
            'query_target' => $queryTarget,
            'summary' => [],
            'detail_data' => $rawData
        ];

        $totalCount = 0;
        foreach ($rawData as $table => $item) {
            if ($item['status'] == 'success') {
                $aggregated['summary'][$table] = $item['count'] . '条数据';
                $totalCount += $item['count'];
            } else {
                $aggregated['summary'][$table] = '查询失败：' . $item['error'];
            }
        }

        $aggregated['summary']['total'] = '总计' . $totalCount . '条数据';

        return $aggregated;
    }
}
```

---

## 三、LLM分析调用（7分钟）

```php
// 在AisocAnalysisService中调用
$analysisResult = $this->llmService->analyzeSecurityData(
    $aggregatedData,
    $userQuery
);

// 返回结构
[
    'event_title' => 'SSH暴力破解攻击事件',
    'event_level' => 'high',
    'analysis_result' => '检测到...',
    'suggestion' => '建议封禁...'
]
```

---

## 本节小结

- DataAggregateService负责汇总多表数据
- 生成摘要信息便于LLM理解
- 调用LlmService进行安全分析

---

## 下节预告

下一节我们将开发核心调度服务AisocAnalysisService。
