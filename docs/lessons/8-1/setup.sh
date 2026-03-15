#!/bin/bash
set -e

echo "=========================================="
echo "8-1 AisocAnalysisService：流程编排"
echo "=========================================="

GREEN='\033[0;32m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

mkdir -p code/app/service
cp docs/lessons/8-1/code/AisocAnalysisService.php code/app/service/

echo -e "${GREEN}✓ AisocAnalysisService创建完成${NC}"
echo ""
echo "=========================================="
echo -e "${GREEN}8-1 完成！${NC}"
echo "=========================================="
