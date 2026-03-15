<?php
// AISOC API 路由配置

use think\facade\Route;

// 首页统计数据
Route::get('/', 'index/index');

// 提交自然语言分析查询
Route::post('analyze', 'index/analyze');

// 事件列表
Route::get('events', 'index/events');

// 事件详情
Route::get('event/:id', 'index/eventDetail');
