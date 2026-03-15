#!/bin/bash

# =====================================================
# 1-1 项目背景与系统架构
# 本节为理论讲解，主要检查开发环境
# =====================================================

set -e

echo "=========================================="
echo "1-1 项目背景与系统架构 - 环境检查"
echo "=========================================="

# 颜色定义
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 项目根目录
PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

echo ""
echo "项目根目录: $PROJECT_ROOT"
echo ""

# 检查PHP
echo -e "${YELLOW}检查 PHP 环境...${NC}"
if command -v php &> /dev/null; then
    PHP_VERSION=$(php -v | head -n 1 | awk '{print $2}')
    echo -e "${GREEN}✓ PHP 版本: $PHP_VERSION${NC}"
else
    echo -e "${RED}✗ PHP 未安装${NC}"
    exit 1
fi

# 检查Composer
echo -e "${YELLOW}检查 Composer...${NC}"
if command -v composer &> /dev/null; then
    echo -e "${GREEN}✓ Composer 已安装${NC}"
else
    echo -e "${RED}✗ Composer 未安装${NC}"
    exit 1
fi

# 检查MySQL
echo -e "${YELLOW}检查 MySQL...${NC}"
if command -v mysql &> /dev/null; then
    echo -e "${GREEN}✓ MySQL 客户端已安装${NC}"
else
    echo -e "${YELLOW}! MySQL 客户端未安装（可选）${NC}"
fi

# 检查Node.js
echo -e "${YELLOW}检查 Node.js...${NC}"
if command -v node &> /dev/null; then
    NODE_VERSION=$(node -v)
    echo -e "${GREEN}✓ Node.js 版本: $NODE_VERSION${NC}"
else
    echo -e "${YELLOW}! Node.js 未安装（前端开发需要）${NC}"
fi

# 创建目录结构
echo ""
echo -e "${YELLOW}创建项目目录结构...${NC}"
mkdir -p code/app/controller
mkdir -p code/app/model
mkdir -p code/app/service
mkdir -p code/config
mkdir -p code/public
mkdir -p code/route
mkdir -p sql
mkdir -p frontend/src/{api,components,views,router}
mkdir -p docs/lessons

echo -e "${GREEN}✓ 目录结构创建完成${NC}"

# 检查ThinkPHP项目
echo ""
echo -e "${YELLOW}检查 ThinkPHP 项目...${NC}"
if [ -f "code/composer.json" ]; then
    echo -e "${GREEN}✓ ThinkPHP 项目已存在${NC}"
else
    echo -e "${YELLOW}! ThinkPHP 项目未初始化${NC}"
    echo "  提示: 后续章节会自动创建"
fi

echo ""
echo "=========================================="
echo -e "${GREEN}环境检查完成！${NC}"
echo "=========================================="
echo ""
echo "本节为理论讲解，无需其他操作。"
echo "请阅读 README.md 了解项目背景和系统架构。"
echo ""
