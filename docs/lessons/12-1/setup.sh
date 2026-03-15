#!/bin/bash
set -e

echo "=========================================="
echo "12-1 ThinkPHP视图开发与Tailwind CSS"
echo "=========================================="

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

PROJECT_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$PROJECT_ROOT"

# 创建目录
mkdir -p code/app/view/index
mkdir -p code/app/controller

# 复制视图文件
echo -e "${YELLOW}复制视图模板...${NC}"
cp docs/lessons/12-1/code/view/layout.html code/app/view/
cp docs/lessons/12-1/code/view/index/*.html code/app/view/index/

# 复制控制器
echo -e "${YELLOW}复制控制器...${NC}"
cp docs/lessons/12-1/code/controller/Index.php code/app/controller/
cp docs/lessons/12-1/code/controller/Api.php code/app/controller/

# 复制路由
echo -e "${YELLOW}复制路由配置...${NC}"
cp docs/lessons/12-1/code/route/app.php code/route/

echo -e "${GREEN}✓ ThinkPHP视图和控制器创建完成${NC}"
echo ""
echo "=========================================="
echo -e "${GREEN}12-1 完成！${NC}"
echo "=========================================="
echo ""
echo "启动服务访问："
echo "  cd code && php think run"
echo "  访问 http://localhost:8000"
echo ""
