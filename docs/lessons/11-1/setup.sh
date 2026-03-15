#!/bin/bash
set -e

echo "=========================================="
echo "11-1 ClickHouse表结构设计与迁移"
echo "=========================================="

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

# 复制SQL文件
cp docs/lessons/11-1/sql/clickhouse_schema.sql sql/

echo -e "${GREEN}✓ ClickHouse表结构已复制到 sql/clickhouse_schema.sql${NC}"
echo ""
echo "=========================================="
echo -e "${GREEN}11-1 完成！${NC}"
echo "=========================================="
echo ""
echo "部署ClickHouse后执行："
echo "  clickhouse-client < sql/clickhouse_schema.sql"
echo ""
