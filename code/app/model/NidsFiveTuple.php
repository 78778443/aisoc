<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * NIDS五元组流量表模型
 */
class NidsFiveTuple extends Model
{
    protected $name = 'nids_five_tuple';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'start_time' => 'datetime:Y-m-d H:i:s',
        'end_time' => 'datetime:Y-m-d H:i:s',
    ];
}
