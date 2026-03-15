<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * NIDS攻击事件表模型
 */
class NidsAttackEvent extends Model
{
    protected $name = 'nids_attack_event';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'occur_time' => 'datetime:Y-m-d H:i:s',
    ];
}
