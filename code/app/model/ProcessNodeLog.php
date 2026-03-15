<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 处理节点日志表模型
 */
class ProcessNodeLog extends Model
{
    protected $name = 'process_node_logs';

    protected $autoWriteTimestamp = true;
    protected $createTime = 'created_at';
    protected $updateTime = false;

    protected $type = [
        'input_data' => 'json',
        'output_data' => 'json',
        'created_at' => 'datetime:Y-m-d H:i:s',
    ];
}
