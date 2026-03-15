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
     * @param string $query 用户查询
     * @return array
     */
    public function recognize(string $query): array
    {
        // 获取所有可用数据源元数据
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

    /**
     * 构建Prompt
     * @param string $query
     * @param array $datasources
     * @return string
     */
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
1. tables：需要查询的表名数组（字符串数组）
2. query_target：查询目标的文字描述
3. filter_conditions：需要的过滤条件描述

只返回JSON，不要其他内容。
EOF;
    }

    /**
     * 解析LLM响应
     * @param string $response
     * @return array
     */
    protected function parseResponse(string $response): array
    {
        $result = json_decode($response, true);

        if (!$result) {
            // 尝试从响应中提取JSON
            if (preg_match('/\{.*\}/s', $response, $matches)) {
                $result = json_decode($matches[0], true);
            }
        }

        // 返回默认结构
        return $result ?: [
            'tables' => [],
            'query_target' => '',
            'filter_conditions' => ''
        ];
    }
}
