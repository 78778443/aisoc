<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 处理节点日志模型
 */
class ProcessNodeLog extends Model
{
    protected $name = 'process_node_logs';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'input_data' => 'json',
        'output_data' => 'json',
        'created_at' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * 关联运营事件
     */
    public function event()
    {
        return $this->belongsTo(OperationEvent::class, 'event_id');
    }
}
