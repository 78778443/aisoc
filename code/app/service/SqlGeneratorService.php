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
        $filters = $intent['filters'] ?? [];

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

            // 构建WHERE条件
            $whereConditions = [];

            // 1. 时间范围条件
            $timeField = $this->getTimeField($table);
            $timeRange = $filters['time_range'] ?? 7;
            if ($timeField) {
                $whereConditions[] = "{$timeField} >= DATE_SUB(NOW(), INTERVAL {$timeRange} DAY)";
            }

            // 2. IP过滤（使用统一的ip和ip_field）
            if (!empty($filters['ip'])) {
                $ip = addslashes($filters['ip']);
                $ipField = $filters['ip_field'] ?? 'asset_ip';

                // 根据表名和ip_field确定使用哪个字段
                $actualField = $this->getIpField($table, $ipField);
                if ($actualField) {
                    $whereConditions[] = "{$actualField} = '{$ip}'";
                }
            }

            // 3. 告警等级过滤
            if (!empty($filters['alarm_level'])) {
                $level = addslashes($filters['alarm_level']);
                if ($table === 'hids_alarm') {
                    $whereConditions[] = "alarm_level = '{$level}'";
                }
            }

            // 4. 漏洞等级过滤
            if (!empty($filters['vuln_level'])) {
                $level = addslashes($filters['vuln_level']);
                if ($table === 'hids_vulnerability') {
                    $whereConditions[] = "vuln_level = '{$level}'";
                }
            }

            // 5. 攻击类型过滤
            if (!empty($filters['attack_type'])) {
                $attackType = addslashes($filters['attack_type']);
                if (in_array($table, ['waf_attack_event', 'nids_attack_event'])) {
                    $whereConditions[] = "attack_type LIKE '%{$attackType}%'";
                }
            }

            // 拼接WHERE子句
            if (!empty($whereConditions)) {
                $sql .= " WHERE " . implode(' AND ', $whereConditions);
            }

            // 添加LIMIT
            $limit = $filters['limit'] ?? 100;
            $sql .= " LIMIT {$limit}";

            $sqlList[] = [
                'table' => $table,
                'sql' => $sql
            ];
        }

        return $sqlList;
    }

    /**
     * 获取表的时间字段
     */
    protected function getTimeField(string $table): string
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
     * 根据表名和期望的IP字段类型，返回实际的IP字段名
     */
    protected function getIpField(string $table, string $ipField): ?string
    {
        // 各表的IP字段映射
        $tableIpFields = [
            'hids_alarm' => ['asset_ip'],
            'hids_vulnerability' => ['asset_ip'],
            'hids_baseline' => ['asset_ip'],
            'hids_asset' => ['ip'],
            'nids_outbound_domain' => ['asset_ip'],
            'waf_attack_event' => ['src_ip', 'dst_ip'],
            'nids_attack_event' => ['src_ip', 'dst_ip'],
            'honeypot_log' => ['src_ip'],
        ];

        if (!isset($tableIpFields[$table])) {
            return null;
        }

        $availableFields = $tableIpFields[$table];

        // 如果指定的字段在该表存在，直接使用
        if (in_array($ipField, $availableFields)) {
            return $ipField;
        }

        // 否则使用表的默认IP字段
        return $availableFields[0] ?? null;
    }
}
