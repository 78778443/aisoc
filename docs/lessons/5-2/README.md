# 5-2 IntentRecognitionService开发实战

**时长**：13分钟

---

## 一、服务设计（2分钟）

### 1.1 输入输出

```
输入：
- 用户查询字符串

输出：
{
    "tables": ["hids_alarm"],
    "query_target": "暴力破解事件",
    "filter_conditions": "..."
}
```

### 1.2 依赖关系

```
IntentRecognitionService
    ↓ 依赖
LlmService（调用LLM）
    ↓ 依赖
DatasourceMetadata（获取表元数据）
```

---

## 二、完整代码（8分钟）

```php
<?php
namespace app\service;

use app\model\DatasourceMetadata;

class IntentRecognitionService
{
    protected $llmService;

    public function __construct(LlmService $llmService)
    {
        $this->llmService = $llmService;
    }

    /**
     * 识别用户查询意图
     */
    public function recognize(string $query): array
    {
        // 获取数据源元数据
        $datasources = DatasourceMetadata::where('is_active', 1)
            ->field('datasource_type, table_name, description, fields')
            ->select()
            ->toArray();

        // 构建Prompt
        $prompt = $this->buildPrompt($query, $datasources);

        // 调用LLM
        $response = $this->llmService->chat($prompt);

        // 解析结果
        return $this->parseResponse($response);
    }

    protected function buildPrompt(string $query, array $datasources): string
    {
        $dsInfo = '';
        foreach ($datasources as $ds) {
            $fields = json_encode($ds['fields'], JSON_UNESCAPED_UNICODE);
            $dsInfo .= "\n- 表名：{$ds['table_name']}，类型：{$ds['datasource_type']}，描述：{$ds['description']}";
            $dsInfo .= "\n  字段：{$fields}";
        }

        return <<<EOF
你是一个安全运营中心的查询意图识别助手，根据用户的自然语言查询，识别需要查询的数据源表和查询目标。

可用数据源列表：
{$dsInfo}

用户查询：{$query}

请返回JSON格式结果，包含：
1. tables：需要查询的表名数组
2. query_target：查询目标的文字描述
3. filter_conditions：需要的过滤条件描述

只返回JSON，不要其他内容。
EOF;
    }

    protected function parseResponse(string $response): array
    {
        $result = json_decode($response, true);

        if (!$result) {
            // 尝试提取JSON
            if (preg_match('/\{.*\}/s', $response, $matches)) {
                $result = json_decode($matches[0], true);
            }
        }

        return $result ?: [
            'tables' => [],
            'query_target' => '',
            'filter_conditions' => ''
        ];
    }
}
```

---

## 三、测试验证（3分钟）

```php
// 测试代码
$service = new IntentRecognitionService(new LlmService());

$result = $service->recognize('查询最近被暴力破解的服务器');
print_r($result);

// 预期输出
// [
//     'tables' => ['hids_alarm'],
//     'query_target' => '暴力破解事件',
//     'filter_conditions' => '告警类型为暴力破解'
// ]
```

---

## 本节小结

- IntentRecognitionService负责理解用户查询意图
- 从数据库获取数据源元数据，构建Prompt
- 调用LLM并解析JSON结果

---

## 下节预告

下一节我们将开发SQL生成服务。
