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
     * @param string $query
     * @return array
     */
    public function recognize(string $query)
    {
        // 获取所有可用数据源元数据
        $datasources = DatasourceMetadata::where('is_active', 1)
            ->field('datasource_type, table_name, description, fields')
            ->select()
            ->toArray();

        $prompt = <<<EOF
你是一个安全运营中心的查询意图识别助手，根据用户的自然语言查询，识别需要查询的数据源表和查询目标。

可用数据源列表：
EOF;

        foreach ($datasources as $ds) {
            $fields = json_encode($ds['fields']);
            $prompt .= "\n- 表名：{$ds['table_name']}，类型：{$ds['datasource_type']}，描述：{$ds['description']}，字段：{$fields}";
        }

        $prompt .= <<<EOF

用户查询：{$query}

请返回JSON格式结果，包含：
1. tables：需要查询的表名数组
2. query_target：查询目标的文字描述
3. filter_conditions：需要的过滤条件描述

只返回JSON，不要其他内容。
EOF;

        $response = $this->llmService->chat($prompt);
        return json_decode($response, true) ?: [
            'tables' => [],
            'query_target' => '',
            'filter_conditions' => ''
        ];
    }
}
