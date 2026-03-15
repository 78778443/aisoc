<?php
namespace app\service;

use ClickHouseDB\Client;

class ClickHouseService
{
    protected $client;

    public function __construct()
    {
        $config = config('clickhouse');
        $this->client = new Client([
            'host' => $config['host'],
            'port' => $config['port'],
            'username' => $config['username'],
            'password' => $config['password'],
            'database' => $config['database'],
            'timeout' => 10,
            'connect_timeout' => 5,
        ]);
    }

    /**
     * 执行查询SQL
     * @param string $sql
     * @param array $bindings
     * @return array
     */
    public function query(string $sql, array $bindings = [])
    {
        $statement = $this->client->select($sql, $bindings);
        return $statement->rows();
    }

    /**
     * 执行写入SQL
     * @param string $sql
     * @param array $bindings
     * @return int
     */
    public function execute(string $sql, array $bindings = [])
    {
        return $this->client->write($sql, $bindings);
    }

    /**
     * 批量插入数据
     * @param string $table
     * @param array $columns
     * @param array $values
     * @return int
     */
    public function insert(string $table, array $columns, array $values)
    {
        return $this->client->insert($table, $values, $columns);
    }
}
