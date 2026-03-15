#!/bin/bash

# =====================================================
# AISOC 课程完整部署脚本
# 按顺序执行所有章节的setup.sh
# =====================================================

set -e

echo "=========================================="
echo "AISOC 智能安全运营中心 - 完整部署"
echo "=========================================="

# 颜色定义
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# 项目根目录
PROJECT_ROOT="$(cd "$(dirname "$0")" && pwd)"
cd "$PROJECT_ROOT"

# MySQL配置（可通过环境变量覆盖）
export MYSQL_HOST="${MYSQL_HOST:-127.0.0.1}"
export MYSQL_PORT="${MYSQL_PORT:-3306}"
export MYSQL_USER="${MYSQL_USER:-root}"
export MYSQL_PASS="${MYSQL_PASS:-}"

echo ""
echo "MySQL连接配置："
echo "  Host: $MYSQL_HOST"
echo "  Port: $MYSQL_PORT"
echo "  User: $MYSQL_USER"
echo ""

# 章节列表
LESSONS=(
    "1-1:项目背景与系统架构"
    "2-1:核心表结构设计"
    "2-2:模拟测试数据生成"
    "3-1:ThinkPHP快速上手"
    "4-1:豆包API接入"
    "5-1:意图识别原理"
    "5-2:IntentRecognitionService开发"
    "6-1:SQL自动生成"
    "6-2:数据查询封装"
    "7-1:数据聚合与分析"
    "8-1:核心调度服务"
    "8-2:处理节点日志"
    "9-1:API接口开发"
    "10-1:功能测试与总结"
    "11-1:ClickHouse扩展(可选)"
    "11-2:ClickHouseService封装"
    "12-1:Web控制台开发"
)

# 执行每个章节
for lesson in "${LESSONS[@]}"; do
    IFS=':' read -r id name <<< "$lesson"

    echo ""
    echo -e "${BLUE}========================================${NC}"
    echo -e "${BLUE}执行 ${id}: ${name}${NC}"
    echo -e "${BLUE}========================================${NC}"

    setup_file="docs/lessons/${id}/setup.sh"

    if [ -f "$setup_file" ]; then
        chmod +x "$setup_file"
        bash "$setup_file"
        echo -e "${GREEN}✓ ${id} 完成${NC}"
    else
        echo -e "${YELLOW}! ${id} setup.sh 不存在，跳过${NC}"
    fi
done

echo ""
echo "=========================================="
echo -e "${GREEN}所有章节部署完成！${NC}"
echo "=========================================="
echo ""
echo "下一步："
echo "  1. 配置 code/.env 中的数据库和LLM API"
echo "  2. 启动服务: cd code && php think run"
echo "  3. 访问: http://localhost:8000"
echo ""
