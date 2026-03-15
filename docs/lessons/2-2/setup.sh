#!/bin/bash

# =====================================================
# 2-2 模拟测试数据生成
# 导入测试数据到MySQL
# =====================================================

set -e

echo "=========================================="
echo "2-2 模拟测试数据生成"
echo "=========================================="

# 颜色定义
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

# 项目根目录
PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

# MySQL连接配置
MYSQL_HOST="${MYSQL_HOST:-127.0.0.1}"
MYSQL_PORT="${MYSQL_PORT:-3306}"
MYSQL_USER="${MYSQL_USER:-root}"
MYSQL_PASS="${MYSQL_PASS:-}"

# SQL文件路径
SQL_FILE="docs/lessons/2-2/sql/mysql_demo_data.sql"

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
cp "$SQL_FILE" sql/mysql_demo_data.sql
echo -e "${GREEN}✓ SQL文件已复制${NC}"

# 执行SQL
echo ""
echo -e "${YELLOW}导入测试数据...${NC}"

if [ -z "$MYSQL_PASS" ]; then
    mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" < "$SQL_FILE"
else
    mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" -p"$MYSQL_PASS" < "$SQL_FILE"
fi

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ 测试数据导入成功${NC}"
else
    echo -e "${RED}✗ 测试数据导入失败${NC}"
    exit 1
fi

# 验证数据
echo ""
echo -e "${YELLOW}验证数据量...${NC}"

VERIFY_SQL="USE \`luzhi-aisoc\`;
SELECT 'hids_asset' AS table_name, COUNT(*) AS count FROM hids_asset
UNION ALL SELECT 'hids_alarm', COUNT(*) FROM hids_alarm
UNION ALL SELECT 'hids_baseline', COUNT(*) FROM hids_baseline
UNION ALL SELECT 'hids_vulnerability', COUNT(*) FROM hids_vulnerability
UNION ALL SELECT 'waf_attack_event', COUNT(*) FROM waf_attack_event
UNION ALL SELECT 'nids_attack_event', COUNT(*) FROM nids_attack_event
UNION ALL SELECT 'nids_five_tuple', COUNT(*) FROM nids_five_tuple
UNION ALL SELECT 'nids_outbound_domain', COUNT(*) FROM nids_outbound_domain
UNION ALL SELECT 'honeypot_log', COUNT(*) FROM honeypot_log;"

if [ -z "$MYSQL_PASS" ]; then
    mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" -t -e "$VERIFY_SQL"
else
    mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" -p"$MYSQL_PASS" -t -e "$VERIFY_SQL"
fi

echo ""
echo "=========================================="
echo -e "${GREEN}2-2 完成！${NC}"
echo "=========================================="
echo ""
echo "测试数据已导入，可以开始开发和测试。"
echo ""
