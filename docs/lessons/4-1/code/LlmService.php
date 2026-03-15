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
        $this->apiUrl = $config['api_url'] ?? '';
        $this->apiKey = $config['api_key'] ?? '';
        $this->model = $config['model'] ?? 'doubao-seed-2-0-mini-260215';
    }

    /**
     * 调用LLM聊天接口
     * @param string $prompt
     * @return string
     * @throws \Exception
     */
    public function chat(string $prompt): string
    {
        if (empty($this->apiUrl) || empty($this->apiKey)) {
            throw new \Exception('LLM API配置不完整，请检查config/llm.php或.env');
        }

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
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($httpCode != 200) {
            throw new \Exception('LLM API调用失败，HTTP状态码：' . $httpCode . '，响应：' . $response);
        }

        if ($error) {
            throw new \Exception('LLM API请求错误：' . $error);
        }

        $result = json_decode($response, true);

        if (!isset($result['choices'][0]['message']['content'])) {
            throw new \Exception('LLM API响应格式错误：' . $response);
        }

        return $result['choices'][0]['message']['content'];
    }

    /**
     * 安全数据分析
     * @param array $aggregatedData 聚合后的数据
     * @param string $userQuery 用户查询
     * @return array
     */
    public function analyzeSecurityData(array $aggregatedData, string $userQuery): array
    {
        $dataJson = json_encode($aggregatedData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $prompt = <<<EOF
你是一个资深安全分析专家，请根据用户的查询和以下安全数据进行分析：

用户查询：{$userQuery}

安全数据：
{$dataJson}

请返回JSON格式结果，包含：
1. event_title：事件标题，简洁明了（不超过20字）
2. event_level：事件等级，可选值：low/medium/high/critical
3. analysis_result：详细的分析结果，说明发现的安全问题和风险
4. suggestion：具体的处置建议

只返回JSON，不要其他内容。
EOF;

        $response = $this->chat($prompt);

        // 尝试解析JSON
        $result = json_decode($response, true);

        if (!$result) {
            // 尝试提取JSON
            if (preg_match('/\{.*\}/s', $response, $matches)) {
                $result = json_decode($matches[0], true);
            }
        }

        return $result ?: [
            'event_title' => '安全分析结果',
            'event_level' => 'medium',
            'analysis_result' => $response,
            'suggestion' => '请根据分析结果采取相应措施'
        ];
    }
}
