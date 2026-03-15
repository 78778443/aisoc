<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 蜜罐攻击日志表模型
 */
class HoneypotLog extends Model
{
    protected $name = 'honeypot_log';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'occur_time' => 'datetime:Y-m-d H:i:s',
    ];
}
