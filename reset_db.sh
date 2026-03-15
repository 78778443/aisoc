#!/bin/bash

# =====================================================
# 清空数据库并重新初始化
# =====================================================

set -e

echo "=========================================="
echo "清空并重新初始化数据库"
echo "=========================================="

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

MYSQL_HOST="${MYSQL_HOST:-127.0.0.1}"
MYSQL_PORT="${MYSQL_PORT:-3306}"
MYSQL_USER="${MYSQL_USER:-root}"
MYSQL_PASS="${MYSQL_PASS:-}"

PROJECT_ROOT="$(cd "$(dirname "$0")" && pwd)"
cd "$PROJECT_ROOT"

echo ""
echo "警告：这将删除所有数据！"
read -p "确定要继续吗？(y/N): " confirm

if [ "$confirm" != "y" ] && [ "$confirm" != "Y" ]; then
    echo "已取消"
    exit 0
fi

echo ""
echo -e "${YELLOW}删除数据库...${NC}"

DROP_SQL="DROP DATABASE IF EXISTS \`luzhi-aisoc\`;"

if [ -z "$MYSQL_PASS" ]; then
    mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" -e "$DROP_SQL"
else
    mysql -h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER" -p"$MYSQL_PASS" -e "$DROP_SQL"
fi

echo -e "${GREEN}✓ 数据库已删除${NC}"

# 执行2-1和2-2的setup.sh
echo ""
echo -e "${YELLOW}重新创建表结构...${NC}"
bash docs/lessons/2-1/setup.sh

echo ""
echo -e "${YELLOW}导入测试数据...${NC}"
bash docs/lessons/2-2/setup.sh

echo ""
echo "=========================================="
echo -e "${GREEN}数据库重置完成！${NC}"
echo "=========================================="
