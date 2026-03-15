#!/bin/bash
set -e

echo "=========================================="
echo "11-2 ClickHouseService封装与数据查询"
echo "=========================================="

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

mkdir -p code/app/service
mkdir -p code/config

cp docs/lessons/11-2/code/ClickHouseService.php code/app/service/
cp docs/lessons/11-2/code/clickhouse.php code/config/

echo -e "${GREEN}✓ ClickHouseService创建完成${NC}"
echo ""
echo "=========================================="
echo -e "${GREEN}11-2 完成！${NC}"
echo "=========================================="
echo ""
echo "安装ClickHouse客户端："
echo "  cd code && composer require clickhouse-db/client"
echo ""
