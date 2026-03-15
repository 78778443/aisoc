<?php
namespace app\service;

use app\model\DatasourceMetadata;

class SqlGeneratorService
{
    /**
     * 根据意图生成SQL
     * @param array $intent
     * @return array
     */
    public function generate(array $intent)
    {
        $tables = $intent['tables'] ?? [];
        $queryTarget = $intent['query_target'] ?? '';
        $filterConditions = $intent['filter_conditions'] ?? '';

        $sqlList = [];

        foreach ($tables as $table) {
            // 获取表元数据
            $metadata = DatasourceMetadata::where('table_name', $table)->find();
            if (!$metadata) {
                continue;
            }

            $fields = array_column($metadata['fields'], 'name');
            $selectFields = implode(', ', $fields);

            // 基础SQL
            $sql = "SELECT {$selectFields} FROM {$table}";

            // 拼接时间条件，默认查最近7天（MySQL语法）
            $timeField = $this->getTimeField($table);
            if ($timeField) {
                $sql .= " WHERE {$timeField} >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            }

            // 简单的过滤条件处理
            if ($filterConditions) {
                if (strpos($sql, 'WHERE') === false) {
                    $sql .= " WHERE ";
                } else {
                    $sql .= " AND ";
                }
                $sql .= $this->parseFilterConditions($filterConditions, $metadata['fields']);
            }

            $sql .= " LIMIT 1000";

            $sqlList[] = [
                'table' => $table,
                'sql' => $sql
            ];
        }

        return $sqlList;
    }

    /**
     * 获取表的时间字段
     * @param string $table
     * @return string
     */
    protected function getTimeField(string $table)
    {
        $map = [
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
        return $map[$table] ?? '';
    }

    /**
     * 解析过滤条件
     * @param string $filterConditions
     * @param array $fields
     * @return string
     */
    protected function parseFilterConditions(string $filterConditions, array $fields)
    {
        // 简单实现，实际可以更复杂
        return "1=1";
    }
}
