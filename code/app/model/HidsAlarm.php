<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * HIDS告警信息表模型
 */
class HidsAlarm extends Model
{
    protected $name = 'hids_alarm';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'occur_time' => 'datetime:Y-m-d H:i:s',
    ];
}
