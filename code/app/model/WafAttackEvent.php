<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * WAF攻击事件表模型
 */
class WafAttackEvent extends Model
{
    protected $name = 'waf_attack_event';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'occur_time' => 'datetime:Y-m-d H:i:s',
    ];
}
