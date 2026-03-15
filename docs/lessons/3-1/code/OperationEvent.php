<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 运营事件主表模型
 */
class OperationEvent extends Model
{
    protected $name = 'operation_events';

    protected $autoWriteTimestamp = true;

    protected $type = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * 关联处理节点日志
     */
    public function nodeLogs()
    {
        return $this->hasMany(ProcessNodeLog::class, 'event_id');
    }
}
