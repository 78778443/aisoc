#!/bin/bash
set -e

echo "=========================================="
echo "10-1 接口测试与课程总结"
echo "=========================================="

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

echo ""
echo "启动服务进行测试..."
echo ""

# 检查PHP服务是否可用
if command -v php &> /dev/null; then
    echo -e "${YELLOW}启动PHP内置服务器...${NC}"
    echo "  访问地址: http://127.0.0.1:8000"
    echo ""
    echo "测试命令："
    echo "  curl http://127.0.0.1:8000/"
    echo "  curl -X POST http://127.0.0.1:8000/analyze -d 'query=查询暴力破解'"
    echo ""
    echo "按 Ctrl+C 停止服务"
    echo ""
    cd code && php think run
else
    echo -e "${YELLOW}PHP未安装，请手动启动服务${NC}"
fi
