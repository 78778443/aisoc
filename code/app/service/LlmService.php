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
你是一个资深安全分析专家。

========================================
【用户原始需求】
{$userQuery}
========================================

请针对上述用户需求，结合以下安全数据进行分析：

安全数据：
{$dataJson}

【分析要求】
1. 首先明确用户的关注点，分析数据时要围绕用户的具体问题展开
2. 如果用户询问特定IP、特定类型的风险，要重点分析相关内容
3. 分析结论要直接回应用户的问题，不要泛泛而谈

【返回格式】
请返回JSON格式结果，包含：
1. event_title：事件标题，简洁明了，要体现用户关注的核心问题
2. event_level：事件等级，可选值：low/medium/high/critical
3. analysis_result：详细的分析结果，使用Markdown格式，包含标题、列表、粗体等
4. suggestion：具体的处置建议，使用Markdown格式，使用有序列表展示步骤

【注意事项】
- 分析结果要紧扣用户原始需求
- analysis_result 和 suggestion 必须使用标准Markdown格式
- 使用换行分隔不同的要点，不要用分号连接
- 有序列表使用 "1. " 格式，每项独占一行
- 重要信息使用 **粗体** 标注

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
