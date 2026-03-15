#!/bin/bash
set -e

echo "=========================================="
echo "7-1 数据聚合与LLM安全分析"
echo "=========================================="

GREEN='\033[0;32m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

mkdir -p code/app/service
cp docs/lessons/7-1/code/DataAggregateService.php code/app/service/

echo -e "${GREEN}✓ DataAggregateService创建完成${NC}"
echo ""
echo "=========================================="
echo -e "${GREEN}7-1 完成！${NC}"
echo "=========================================="
