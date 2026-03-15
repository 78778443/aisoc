#!/bin/bash

# =====================================================
# 3-1 ThinkPHP8核心概念与服务层设计
# 创建ThinkPHP项目基础结构
# =====================================================

set -e

echo "=========================================="
echo "3-1 ThinkPHP8核心概念与服务层设计"
echo "=========================================="

# 颜色定义
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

# 项目根目录
PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

echo ""
echo "项目根目录: $PROJECT_ROOT"
echo ""

# 创建目录结构
echo -e "${YELLOW}创建目录结构...${NC}"
mkdir -p code/app/controller
mkdir -p code/app/model
mkdir -p code/app/service
mkdir -p code/config
mkdir -p code/public
mkdir -p code/route
mkdir -p code/runtime

# 检查是否已有ThinkPHP项目
if [ -f "code/composer.json" ]; then
    echo -e "${GREEN}✓ ThinkPHP项目已存在${NC}"
else
    echo -e "${YELLOW}创建ThinkPHP项目...${NC}"
    cd code

    # 创建composer.json
    cat > composer.json << 'EOF'
{
    "name": "aisoc/aisoc",
    "type": "project",
    "require": {
        "php": ">=8.0",
        "topthink/framework": "^8.0",
        "topthink/think-orm": "^3.0"
    },
    "autoload": {
        "psr-4": {
            "app\\": "app/"
        }
    },
    "config": {
        "preferred-install": "dist",
        "sort-packages": true
    }
}
EOF

    echo -e "${GREEN}✓ composer.json 创建完成${NC}"
    cd "$PROJECT_ROOT"
fi

# 复制配置文件
echo -e "${YELLOW}创建配置文件...${NC}"

# 数据库配置
cat > code/config/database.php << 'EOF'
<?php
return [
    'default' => 'mysql',
    'connections' => [
        'mysql' => [
            'type' => 'mysql',
            'hostname' => env('database.hostname', '127.0.0.1'),
            'database' => env('database.database', 'luzhi-aisoc'),
            'username' => env('database.username', 'root'),
            'password' => env('database.password', ''),
            'hostport' => env('database.hostport', '3306'),
            'charset' => 'utf8mb4',
            'prefix' => '',
        ],
    ],
];
EOF

# 应用配置
cat > code/config/app.php << 'EOF'
<?php
return [
    'default_timezone' => 'Asia/Shanghai',
    'default_lang' => 'zh-cn',
];
EOF

# 创建入口文件
cat > code/public/index.php << 'EOF'
<?php
require __DIR__ . '/../vendor/autoload.php';

$http = (new think\App())->http;

$response = $http->run();

$response->send();

$http->end($response);
EOF

# 创建.env示例
cat > code/.env.example << 'EOF'
APP_DEBUG = true

[DATABASE]
TYPE = mysql
HOSTNAME = 127.0.0.1
DATABASE = luzhi-aisoc
USERNAME = root
PASSWORD =
HOSTPORT = 3306
EOF

# 复制.env
if [ ! -f "code/.env" ]; then
    cp code/.env.example code/.env
fi

echo -e "${GREEN}✓ 配置文件创建完成${NC}"

# 安装依赖
echo ""
echo -e "${YELLOW}安装Composer依赖...${NC}"
cd code
if [ -f "composer.lock" ]; then
    echo "依赖已安装，跳过"
else
    composer install --no-dev 2>/dev/null || composer install --no-dev --ignore-platform-reqs || true
fi
cd "$PROJECT_ROOT"

echo ""
echo "=========================================="
echo -e "${GREEN}3-1 完成！${NC}"
echo "=========================================="
echo ""
echo "ThinkPHP项目结构已创建。"
echo ""
echo "下一步："
echo "  1. 配置 code/.env 中的数据库连接"
echo "  2. 运行 composer install 安装依赖"
echo ""
