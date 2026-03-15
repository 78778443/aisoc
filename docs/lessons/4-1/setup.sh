#!/bin/bash

# =====================================================
# 4-1 豆包API接入与LlmService封装
# =====================================================

set -e

echo "=========================================="
echo "4-1 豆包API接入与LlmService封装"
echo "=========================================="

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

# 创建目录
mkdir -p code/app/service
mkdir -p code/config

# 复制Service文件
echo -e "${YELLOW}复制LlmService...${NC}"
cp docs/lessons/4-1/code/LlmService.php code/app/service/

# 复制配置文件
echo -e "${YELLOW}复制配置文件...${NC}"
cp docs/lessons/4-1/code/llm.php code/config/

# 更新.env示例
echo -e "${YELLOW}更新.env配置...${NC}"
if [ -f "code/.env" ]; then
    if ! grep -q "\[LLM\]" code/.env; then
        cat >> code/.env << 'EOF'

[LLM]
API_URL =
API_KEY =
MODEL = doubao-seed-2-0-mini-260215
EOF
    fi
fi

echo ""
echo -e "${GREEN}✓ LlmService创建完成${NC}"
echo ""
echo "=========================================="
echo -e "${GREEN}4-1 完成！${NC}"
echo "=========================================="
echo ""
echo "请在 code/.env 中配置LLM API："
echo "  API_URL = 你的API地址"
echo "  API_KEY = 你的API密钥"
echo ""
