<?php
// AISOC API 路由配置

use think\facade\Route;

// 首页（Web页面）
Route::get('/', 'index/index');

// 提交自然语言分析查询
Route::post('analyze', 'index/analyze');

// 流式分析接口
Route::get('stream-analyze', 'index/streamAnalyze');

// 事件列表（Web页面）
Route::get('events', 'index/events');

// 事件详情（Web页面）
Route::get('event/:id', 'index/detail');

// API接口（返回JSON）
Route::get('api/', 'api/index');
Route::post('api/analyze', 'api/analyze');
Route::get('api/events', 'api/events');
Route::get('api/event/:id', 'api/detail');
