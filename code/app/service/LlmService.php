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
     * @param string $prompt
     * @return string
     */
    public function chat(string $prompt)
    {
        $data = [
            'model' => $this->model,
            'input' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'input_text',
                            'text' => $prompt
                        ]
                    ]
                ]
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

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode != 200) {
            throw new \Exception('LLM API调用失败，HTTP状态码：' . $httpCode . '，响应：' . $response);
        }

        $result = json_decode($response, true);

        // 豜包API响应格式：output[].content[].text
        foreach ($result['output'] ?? [] as $item) {
            if ($item['type'] === 'message' && isset($item['content'][0]['text'])) {
                return $item['content'][0]['text'];
            }
        }

        return '';
    }

    /**
     * 安全数据分析
     * @param array $aggregatedData
     * @param string $userQuery
     * @return array
     */
    public function analyzeSecurityData(array $aggregatedData, string $userQuery)
    {
        $dataJson = json_encode($aggregatedData, JSON_UNESCAPED_UNICODE);

        $prompt = <<<EOF
你是一个资深安全分析专家，请根据用户的查询和以下安全数据进行分析：

用户查询：{$userQuery}

安全数据：
{$dataJson}

请返回JSON格式结果，包含：
1. event_title：事件标题，简洁明了
2. event_level：事件等级，可选值：low/medium/high/critical
3. analysis_result：详细的分析结果，说明发现的安全问题
4. suggestion：具体的处置建议

只返回JSON，不要其他内容。
EOF;

        $response = $this->chat($prompt);
        return json_decode($response, true) ?: [
            'event_title' => '安全分析结果',
            'event_level' => 'medium',
            'analysis_result' => '分析失败',
            'suggestion' => '请重试'
        ];
    }
}
