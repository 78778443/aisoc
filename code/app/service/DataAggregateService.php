<?php
namespace app\service;

class DataAggregateService
{
    /**
     * 聚合多表数据
     * @param array $rawData
     * @param string $queryTarget
     * @return array
     */
    public function aggregate(array $rawData, string $queryTarget)
    {
        $aggregated = [
            'query_target' => $queryTarget,
            'summary' => [],
            'detail_data' => $rawData
        ];

        // 统计各表数据量
        $totalCount = 0;
        foreach ($rawData as $table => $item) {
            if ($item['status'] == 'success') {
                $aggregated['summary'][$table] = $item['count'] . '条数据';
                $totalCount += $item['count'];
            } else {
                $aggregated['summary'][$table] = '查询失败：' . $item['error'];
            }
        }

        $aggregated['summary']['total'] = '总计' . $totalCount . '条数据';

        return $aggregated;
    }
}
