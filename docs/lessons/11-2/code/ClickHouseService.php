<?php
namespace app\service;

class ClickHouseService
{
    protected $client;
    protected $enabled = false;

    public function __construct()
    {
        $config = config('clickhouse');

        if (empty($config['host'])) {
            return; // ClickHouse未配置
        }

        try {
            // 需要安装 clickhouse-db/client
            // composer require clickhouse-db/client
            $this->client = new \ClickHouseDB\Client([
                'host' => $config['host'],
                'port' => $config['port'] ?? 8123,
                'username' => $config['username'] ?? 'default',
                'password' => $config['password'] ?? '',
                'database' => $config['database'] ?? 'luzhi-aisoc',
                'timeout' => 10,
                'connect_timeout' => 5,
            ]);

            $this->client->ping();
            $this->enabled = true;
        } catch (\Exception $e) {
            // ClickHouse连接失败，降级到MySQL
            $this->enabled = false;
        }
    }

    /**
     * 检查ClickHouse是否可用
     */
    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    /**
     * 执行查询SQL
     * @param string $sql
     * @return array
     */
    public function query(string $sql): array
    {
        if (!$this->enabled) {
            return [];
        }

        try {
            $statement = $this->client->select($sql);
            return $statement->rows();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * 执行写入SQL
     * @param string $sql
     * @return bool
     */
    public function execute(string $sql): bool
    {
        if (!$this->enabled) {
            return false;
        }

        try {
            $this->client->write($sql);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 批量插入数据
     * @param string $table
     * @param array $columns
     * @param array $values
     * @return bool
     */
    public function insert(string $table, array $columns, array $values): bool
    {
        if (!$this->enabled || empty($values)) {
            return false;
        }

        try {
            $this->client->insert($table, $values, $columns);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
