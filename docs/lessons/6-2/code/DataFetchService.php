<?php
namespace app\service;

use think\facade\Db;

class DataFetchService
{
    /**
     * 批量执行SQL获取数据
     * 使用MySQL查询（后续可切换至ClickHouse）
     * @param array $sqlList SQL列表
     * @return array 查询结果
     */
    public function fetch(array $sqlList): array
    {
        $result = [];

        foreach ($sqlList as $item) {
            $table = $item['table'];
            $sql = $item['sql'];

            try {
                // 使用MySQL查询
                $data = Db::query($sql);

                $result[$table] = [
                    'status' => 'success',
                    'data' => $data,
                    'count' => count($data),
                    'sql' => $sql
                ];
            } catch (\Exception $e) {
                $result[$table] = [
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                    'sql' => $sql
                ];
            }
        }

        return $result;
    }
}
