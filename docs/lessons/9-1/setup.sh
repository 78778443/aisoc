#!/bin/bash
set -e

echo "=========================================="
echo "9-1 控制器开发与路由配置"
echo "=========================================="

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

mkdir -p code/app/controller
mkdir -p code/route

cp docs/lessons/9-1/code/Index.php code/app/controller/
cp docs/lessons/9-1/code/app.php code/route/

echo -e "${GREEN}✓ 控制器和路由创建完成${NC}"
echo ""
echo "=========================================="
echo -e "${GREEN}9-1 完成！${NC}"
echo "=========================================="
echo ""
echo "启动服务测试："
echo "  cd code && php think run"
echo ""
