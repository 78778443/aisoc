<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * NIDS出网域名记录表模型
 */
class NidsOutboundDomain extends Model
{
    protected $name = 'nids_outbound_domain';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'first_time' => 'datetime:Y-m-d H:i:s',
        'last_time' => 'datetime:Y-m-d H:i:s',
    ];
}
