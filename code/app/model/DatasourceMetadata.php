<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 数据源元数据表模型
 */
class DatasourceMetadata extends Model
{
    protected $name = 'datasource_metadata';

    protected $type = [
        'fields' => 'json',
        'is_active' => 'boolean',
    ];
}
