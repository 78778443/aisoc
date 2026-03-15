<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 数据源元数据模型
 */
class DatasourceMetadata extends Model
{
    protected $name = 'datasource_metadata';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'fields' => 'json',
    ];
}
