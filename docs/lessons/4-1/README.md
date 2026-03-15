# 4-1 豆包API接入与LlmService封装

**时长**：15分钟

---

## 一、豆包API介绍（2分钟）

### 1.1 豆包API概述

```
豆包是字节跳动旗下的AI大模型服务

特点：
- 国内可直接访问
- 性价比高
- 支持多种模型
- API兼容OpenAI格式
```

### 1.2 API调用方式

```php
// 请求示例
POST https://ark.cn-beijing.volces.com/api/v3/chat/completions
Headers:
  Authorization: Bearer {API_KEY}
  Content-Type: application/json

Body:
{
    "model": "doubao-seed-2-0-mini-260215",
    "messages": [
        {"role": "user", "content": "你好"}
    ]
}
```

---

## 二、配置文件（3分钟）

### 2.1 环境变量配置

```env
# .env
[LLM]
API_URL = https://ark.cn-beijing.volces.com/api/v3/chat/completions
API_KEY = your_api_key_here
MODEL = doubao-seed-2-0-mini-260215
```

### 2.2 配置文件

```php
<?php
// config/llm.php
return [
    'api_url' => env('llm.api_url', ''),
    'api_key' => env('llm.api_key', ''),
    'model' => env('llm.model', 'doubao-seed-2-0-mini-260215'),
];
```

---

## 三、LlmService封装（7分钟）

### 3.1 完整代码

```php
<?php
namespace app\service;

class LlmService
{
    protected $apiUrl;
    protected $apiKey;
    protected $model;

    public function __construct()
    {
        $config = config('llm');
        $this->apiUrl = $config['api_url'];
        $this->apiKey = $config['api_key'];
        $this->model = $config['model'];
    }

    /**
     * 调用LLM聊天接口
     */
    public function chat(string $prompt): string
    {
        $data = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ]
        ];

        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode != 200) {
            throw new \Exception('LLM API调用失败: ' . $response);
        }

        $result = json_decode($response, true);
        return $result['choices'][0]['message']['content'] ?? '';
    }

    /**
     * 安全数据分析
     */
    public function analyzeSecurityData(array $data, string $query): array
    {
        $prompt = $this->buildAnalysisPrompt($data, $query);
        $response = $this->chat($prompt);
        return json_decode($response, true) ?: [];
    }

    protected function buildAnalysisPrompt(array $data, string $query): string
    {
        $dataJson = json_encode($data, JSON_UNESCAPED_UNICODE);
        return <<<EOF
你是一个资深安全分析专家，请根据用户的查询和以下安全数据进行分析：

用户查询：{$query}

安全数据：
{$dataJson}

请返回JSON格式结果，包含：
1. event_title：事件标题
2. event_level：事件等级(low/medium/high/critical)
3. analysis_result：详细分析
4. suggestion：处置建议

只返回JSON，不要其他内容。
EOF;
    }
}
```

---

## 四、测试LLM服务（3分钟）

### 4.1 测试代码

```php
// 测试脚本
$llm = new LlmService();
$result = $llm->chat('你好，请介绍一下你自己');
echo $result;
```

---

## 本节小结

- 封装LlmService统一调用豆包API
- 使用cURL发送HTTP请求
- 支持Prompt构建和JSON解析

---

## 下节预告

下一节我们将开发意图识别模块。
