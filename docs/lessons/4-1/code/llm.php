<?php
// LLM配置文件
return [
    // API地址
    'api_url' => env('llm.api_url', ''),

    // API密钥
    'api_key' => env('llm.api_key', ''),

    // 模型名称
    'model' => env('llm.model', 'doubao-seed-2-0-mini-260215'),

    // 请求超时（秒）
    'timeout' => 60,
];
