#!/bin/bash

# =====================================================
# 2-1 核心表结构设计
# 创建MySQL数据库和表结构
# =====================================================

set -e

echo "=========================================="
echo "2-1 核心表结构设计"
echo "=========================================="

# 颜色定义
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

# 项目根目录
PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

# MySQL连接配置（可通过环境变量覆盖）
MYSQL_HOST="${MYSQL_HOST:-127.0.0.1}"
MYSQL_PORT="${MYSQL_PORT:-3306}"
MYSQL_USER="${MYSQL_USER:-root}"
MYSQL_PASS="${MYSQL_PASS:-}"

# SQL文件路径
SQL_FILE="docs/lessons/2-1/sql/mysql_schema.sql"

echo ""
echo "MySQL连接信息："
echo "  Host: $MYSQL_HOST"
echo "  Port: $MYSQL_PORT"
echo "  User: $MYSQL_USER"
echo ""

# 检查SQL文件
if [ ! -f "$SQL_FILE" ]; then
    echo -e "${RED}✗ SQL文件不存在: $SQL_FILE${NC}"
    exit 1
fi

# 复制到sql目录
echo -e "${YELLOW}复制SQL文件到sql目录...${NC}"
cp "$SQL_FILE" sql/mysql_schema.sql
echo -e "${GREEN}✓ SQL文件已复制${NC}"

# 执行SQL
echo ""
echo -e "${YELLOW}执行建表SQL...${NC}"

if [ -z "$MYSQL_PASS" ]; then
    mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" < "$SQL_FILE"
else
    mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" -p"$MYSQL_PASS" < "$SQL_FILE"
fi

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ 数据库和表创建成功${NC}"
else
    echo -e "${RED}✗ 数据库创建失败${NC}"
    exit 1
fi

# 验证表
echo ""
echo -e "${YELLOW}验证表创建...${NC}"

VERIFY_SQL="USE \`luzhi-aisoc\`; SHOW TABLES;"

if [ -z "$MYSQL_PASS" ]; then
    TABLES=$(mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" -N -e "$VERIFY_SQL")
else
    TABLES=$(mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" -p"$MYSQL_PASS" -N -e "$VERIFY_SQL")
fi

TABLE_COUNT=$(echo "$TABLES" | wc -l)
echo -e "${GREEN}✓ 已创建 $TABLE_COUNT 张表${NC}"
echo ""
echo "表列表："
echo "$TABLES" | while read table; do
    echo "  - $table"
done

echo ""
echo "=========================================="
echo -e "${GREEN}2-1 完成！${NC}"
echo "=========================================="
echo ""
echo "数据库 luzhi-aisoc 已创建，包含所有业务表和日志表。"
echo ""
