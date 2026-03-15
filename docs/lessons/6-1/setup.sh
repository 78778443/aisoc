#!/bin/bash
set -e

echo "=========================================="
echo "6-1 SQL自动生成：SqlGeneratorService"
echo "=========================================="

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

mkdir -p code/app/service
cp docs/lessons/6-1/code/SqlGeneratorService.php code/app/service/

echo -e "${GREEN}✓ SqlGeneratorService创建完成${NC}"
echo ""
echo "=========================================="
echo -e "${GREEN}6-1 完成！${NC}"
echo "=========================================="
