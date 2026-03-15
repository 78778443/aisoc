<?php
namespace app\service;

class DataAggregateService
{
    /**
     * 聚合多表数据
     * @param array $rawData 原始数据
     * @param string $queryTarget 查询目标
     * @return array 聚合后的数据
     */
    public function aggregate(array $rawData, string $queryTarget): array
    {
        $aggregated = [
            'query_target' => $queryTarget,
            'summary' => [],
            'detail_data' => $rawData
        ];

        // 统计各表数据量
        $totalCount = 0;
        $successTables = 0;

        foreach ($rawData as $table => $item) {
            if ($item['status'] === 'success') {
                $count = $item['count'];
                $aggregated['summary'][$table] = "{$count}条数据";
                $totalCount += $count;
                $successTables++;

                // 提取关键字段（用于LLM分析）
                $aggregated['key_info'][$table] = $this->extractKeyInfo($item['data'], $table);
            } else {
                $aggregated['summary'][$table] = '查询失败：' . ($item['error'] ?? '未知错误');
            }
        }

        $aggregated['summary']['total'] = "总计{$totalCount}条数据，{$successTables}个表";

        // 如果数据量太大，截断detail_data
        if ($totalCount > 100) {
            // 只保留前100条数据用于分析
            $aggregated['detail_data'] = $this->truncateData($rawData, 100);
        }

        return $aggregated;
    }

    /**
     * 提取关键信息
     */
    protected function extractKeyInfo(array $data, string $table): array
    {
        if (empty($data)) {
            return [];
        }

        $keyInfo = [];

        // 根据表类型提取关键信息
        switch ($table) {
            case 'hids_alarm':
                $keyInfo['alarm_types'] = array_unique(array_column($data, 'alarm_type'));
                $keyInfo['levels'] = array_count_values(array_column($data, 'alarm_level'));
                $keyInfo['affected_ips'] = array_unique(array_column($data, 'asset_ip'));
                break;

            case 'waf_attack_event':
            case 'nids_attack_event':
                $keyInfo['attack_types'] = array_unique(array_column($data, 'attack_type'));
                $keyInfo['source_ips'] = array_unique(array_column($data, 'src_ip'));
                $keyInfo['target_ips'] = array_unique(array_column($data, 'dst_ip'));
                break;

            case 'honeypot_log':
                $keyInfo['attacker_ips'] = array_unique(array_column($data, 'src_ip'));
                $keyInfo['attack_actions'] = array_unique(array_column($data, 'attack_action'));
                break;

            default:
                // 通用处理：取前5条作为示例
                $keyInfo['sample'] = array_slice($data, 0, 5);
        }

        return $keyInfo;
    }

    /**
     * 截断数据
     */
    protected function truncateData(array $rawData, int $limit): array
    {
        $truncated = [];
        foreach ($rawData as $table => $item) {
            if ($item['status'] === 'success' && count($item['data']) > $limit) {
                $item['data'] = array_slice($item['data'], 0, $limit);
                $item['truncated'] = true;
                $item['original_count'] = $item['count'];
                $item['count'] = $limit;
            }
            $truncated[$table] = $item;
        }
        return $truncated;
    }
}
