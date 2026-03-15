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

        // 构建数据源描述
        $dsDescription = "";
        foreach ($datasources as $ds) {
            // fields 可能是字符串或数组
            $fields = $ds['fields'];
            if (is_string($fields)) {
                $fields = json_decode($fields, true);
            }
            $fieldList = array_map(function($f) {
                return "{$f['name']}({$f['desc']})";
            }, $fields ?: []);
            $dsDescription .= "\n【{$ds['table_name']}】{$ds['description']}\n   字段: " . implode(', ', $fieldList) . "\n";
        }

        $prompt = <<<EOF
你是一个安全运营中心的SQL查询意图识别助手。根据用户的自然语言查询，识别需要查询的表和过滤条件。

## 可用数据源表
{$dsDescription}

## 重要规则
1. **表选择原则**：
   - 如果用户查询某个IP的"安全风险"、"安全问题"，应该查询该IP相关的：hids_alarm、hids_vulnerability、hids_baseline
   - 如果用户查询"攻击事件"、"被攻击"，才查询 waf_attack_event、nids_attack_event（此时IP作为dst_ip目标IP）
   - 如果用户查询"外联"、"出网域名"，查询 nids_outbound_domain
   - 不要返回无关的表！

2. **IP字段对应关系**：
   - hids_alarm、hids_vulnerability、hids_baseline、nids_outbound_domain 使用 asset_ip
   - waf_attack_event、nids_attack_event 使用 dst_ip（目标IP，被攻击的IP）
   - 如果用户问"攻击来源"、"源IP"，waf_attack_event、nids_attack_event 使用 src_ip

## 用户查询
{$query}

## 输出要求
返回JSON格式，包含以下字段：
1. tables: 需要查询的表名数组（只选择与查询直接相关的表）
2. query_target: 查询目标的简要描述
3. filters: 过滤条件对象
   - ip: 用户指定的IP地址
   - ip_field: IP对应的字段名（asset_ip 或 dst_ip 或 src_ip）
   - alarm_level: 告警等级（critical/high/medium/low）
   - vuln_level: 漏洞等级
   - time_range: 时间范围天数（默认7）
   - limit: 返回条数限制（默认100）

## 示例
用户: "192.168.1.10有安全风险吗"
返回: {"tables": ["hids_alarm", "hids_vulnerability", "hids_baseline"], "query_target": "查询192.168.1.10的安全风险", "filters": {"ip": "192.168.1.10", "ip_field": "asset_ip"}}

用户: "查询192.168.1.10被攻击的记录"
返回: {"tables": ["waf_attack_event", "nids_attack_event"], "query_target": "查询针对192.168.1.10的攻击", "filters": {"ip": "192.168.1.10", "ip_field": "dst_ip"}}

用户: "最近一周的高危告警"
返回: {"tables": ["hids_alarm"], "query_target": "查询高危告警", "filters": {"alarm_level": "high", "time_range": 7}}

用户: "查询WAF攻击事件"
返回: {"tables": ["waf_attack_event"], "query_target": "查询WAF攻击事件", "filters": {}}

只返回JSON，不要其他内容。
EOF;

        $response = $this->llmService->chat($prompt);
        $result = json_decode($response, true);

        if (!$result) {
            return [
                'tables' => [],
                'query_target' => '',
                'filters' => []
            ];
        }

        // 确保 filters 存在
        if (!isset($result['filters'])) {
            $result['filters'] = [];
        }

        return $result;
    }
}
