<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * HIDS基线检查表模型
 */
class HidsBaseline extends Model
{
    protected $name = 'hids_baseline';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'check_time' => 'datetime:Y-m-d H:i:s',
    ];
}
