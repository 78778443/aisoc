<?php
namespace app\service;

use app\model\DatasourceMetadata;

class SqlGeneratorService
{
    /**
     * 时间字段映射
     */
    protected array $timeFieldMap = [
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

    /**
     * 根据意图生成SQL
     * @param array $intent 意图识别结果
     * @return array SQL列表
     */
    public function generate(array $intent): array
    {
        $tables = $intent['tables'] ?? [];
        $filterConditions = $intent['filter_conditions'] ?? '';

        $sqlList = [];

        foreach ($tables as $table) {
            // 获取表元数据
            $metadata = DatasourceMetadata::where('table_name', $table)->find();
            if (!$metadata) {
                continue;
            }

            $sql = $this->buildSql($table, $metadata, $filterConditions);
            $sqlList[] = [
                'table' => $table,
                'sql' => $sql
            ];
        }

        return $sqlList;
    }

    /**
     * 构建SQL语句
     */
    protected function buildSql(string $table, $metadata, string $filterConditions): string
    {
        // 获取字段列表
        $fields = array_column($metadata['fields']->toArray(), 'name');
        $selectFields = implode(', ', $fields);

        // 基础SQL
        $sql = "SELECT {$selectFields} FROM {$table}";

        // 添加时间条件（默认查最近7天）
        $timeField = $this->getTimeField($table);
        $whereAdded = false;

        if ($timeField) {
            $sql .= " WHERE {$timeField} >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            $whereAdded = true;
        }

        // 解析过滤条件
        if ($filterConditions) {
            $filterSql = $this->parseFilterConditions($filterConditions, $metadata);
            if ($filterSql) {
                if ($whereAdded) {
                    $sql .= " AND " . $filterSql;
                } else {
                    $sql .= " WHERE " . $filterSql;
                }
            }
        }

        // 添加LIMIT
        $sql .= " LIMIT 1000";

        return $sql;
    }

    /**
     * 获取表的时间字段
     */
    protected function getTimeField(string $table): string
    {
        return $this->timeFieldMap[$table] ?? '';
    }

    /**
     * 解析过滤条件
     * TODO: 实现更复杂的条件解析
     */
    protected function parseFilterConditions(string $filterConditions, $metadata): string
    {
        // 简单实现：可以根据filterConditions文本提取关键字
        // 这里先返回空，后续可以用LLM来生成条件

        // 常见关键词匹配
        $patterns = [
            '/暴力破解/' => "alarm_type LIKE '%暴力破解%'",
            '/SQL注入/' => "attack_type LIKE '%SQL注入%'",
            '/XSS/' => "attack_type LIKE '%XSS%'",
            '/异常登录/' => "alarm_type LIKE '%异常登录%'",
            '/漏洞/' => "alarm_type LIKE '%漏洞%' OR vuln_name IS NOT NULL",
        ];

        foreach ($patterns as $pattern => $condition) {
            if (preg_match($pattern, $filterConditions)) {
                return $condition;
            }
        }

        return '';
    }
}
