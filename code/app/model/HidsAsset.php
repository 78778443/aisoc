<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * HIDS资产信息表模型
 */
class HidsAsset extends Model
{
    protected $name = 'hids_asset';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'create_time' => 'datetime:Y-m-d H:i:s',
    ];
}
