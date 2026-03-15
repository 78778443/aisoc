#!/bin/bash

# =====================================================
# 5-2 IntentRecognitionService开发实战
# =====================================================

set -e

echo "=========================================="
echo "5-2 IntentRecognitionService开发实战"
echo "=========================================="

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

# 创建目录
mkdir -p code/app/service

# 复制Service文件
echo -e "${YELLOW}复制IntentRecognitionService...${NC}"
cp docs/lessons/5-2/code/IntentRecognitionService.php code/app/service/

echo ""
echo -e "${GREEN}✓ IntentRecognitionService创建完成${NC}"
echo ""
echo "=========================================="
echo -e "${GREEN}5-2 完成！${NC}"
echo "=========================================="
echo ""
