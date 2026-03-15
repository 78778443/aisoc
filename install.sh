#!/bin/bash

# =====================================================
# AISOC 一键安装脚本
# 智能安全运营中心 - 自动化部署
# =====================================================

set -e

# 颜色定义
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
CYAN='\033[0;36m'
NC='\033[0m'

# 项目信息
PROJECT_NAME="AISOC"
PROJECT_VERSION="1.0.0"

# 项目根目录
PROJECT_ROOT="$(cd "$(dirname "$0")" && pwd)"

# 打印横幅
print_banner() {
    echo -e "${CYAN}"
    echo "=========================================="
    echo "   ____   ____     ____   _____  ___  ___"
    echo "  / __ \\ / __ \\   / __ \\ / ___/ / _ \\/ _ \\"
    echo " / / / // /_/ /  / / / // /__  /  __/  __/"
    echo "/_/ /_/ \\____/  /_/ /_/ \\___/  \\___/\\___/"
    echo ""
    echo "   智能安全运营中心 v${PROJECT_VERSION}"
    echo "=========================================="
    echo -e "${NC}"
}

# 检查命令是否存在
check_command() {
    if ! command -v $1 &> /dev/null; then
        return 1
    fi
    return 0
}

# 检查系统依赖
check_dependencies() {
    echo -e "${BLUE}[1/6] 检查系统依赖...${NC}"

    local missing=()

    # 检查 PHP
    if check_command php; then
        PHP_VERSION=$(php -r "echo PHP_VERSION;" | cut -d. -f1,2)
        echo -e "  ${GREEN}✓${NC} PHP ${PHP_VERSION}"
    else
        missing+=("php")
        echo -e "  ${RED}✗${NC} PHP (未安装)"
    fi

    # 检查 Composer
    if check_command composer; then
        echo -e "  ${GREEN}✓${NC} Composer"
    else
        missing+=("composer")
        echo -e "  ${RED}✗${NC} Composer (未安装)"
    fi

    # 检查 Docker
    if check_command docker; then
        echo -e "  ${GREEN}✓${NC} Docker"
    else
        missing+=("docker")
        echo -e "  ${YELLOW}!${NC} Docker (未安装，可选手动安装MySQL)"
    fi

    # 检查 MySQL 客户端
    if check_command mysql; then
        echo -e "  ${GREEN}✓${NC} MySQL Client"
    else
        echo -e "  ${YELLOW}!${NC} MySQL Client (可选)"
    fi

    if [ ${#missing[@]} -gt 0 ]; then
        echo ""
        echo -e "${RED}缺少必要依赖: ${missing[*]}${NC}"
        echo ""
        echo "安装建议："
        echo "  Ubuntu/Debian: sudo apt install php php-cli php-mysql composer"
        echo "  CentOS/RHEL:   sudo yum install php php-cli php-mysqlnd composer"
        echo "  macOS:         brew install php composer"
        echo ""
        exit 1
    fi

    # 检查 PHP 扩展
    echo ""
    echo "检查 PHP 扩展..."

    local required_exts=("pdo" "pdo_mysql" "json" "mbstring" "curl")
    local missing_exts=()

    for ext in "${required_exts[@]}"; do
        if php -m | grep -qi "^${ext}$"; then
            echo -e "  ${GREEN}✓${NC} ${ext}"
        else
            missing_exts+=("$ext")
            echo -e "  ${RED}✗${NC} ${ext}"
        fi
    done

    if [ ${#missing_exts[@]} -gt 0 ]; then
        echo ""
        echo -e "${YELLOW}警告: 缺少 PHP 扩展: ${missing_exts[*]}${NC}"
        echo "请安装后再运行此脚本"
        exit 1
    fi
}

# 启动 Docker 服务
start_docker_services() {
    echo -e "${BLUE}[2/6] 启动 Docker 服务...${NC}"

    if ! check_command docker; then
        echo -e "${YELLOW}Docker 未安装，跳过此步骤${NC}"
        echo -e "${YELLOW}请确保已手动安装 MySQL 8.0${NC}"
        return 0
    fi

    cd "$PROJECT_ROOT"

    if [ -f "docker-compose.yml" ]; then
        docker-compose up -d

        echo -e "${GREEN}Docker 服务已启动${NC}"
        echo "等待 MySQL 就绪..."

        # 等待 MySQL 就绪
        local count=0
        while [ $count -lt 30 ]; do
            if docker exec aisoc-mysql mysqladmin ping -h localhost -uroot -proot &>/dev/null; then
                echo -e "${GREEN}✓ MySQL 已就绪${NC}"
                break
            fi
            sleep 1
            count=$((count + 1))
            echo -n "."
        done
        echo ""

        if [ $count -eq 30 ]; then
            echo -e "${RED}MySQL 启动超时${NC}"
            exit 1
        fi
    else
        echo -e "${YELLOW}未找到 docker-compose.yml${NC}"
    fi
}

# 安装 PHP 依赖
install_php_dependencies() {
    echo -e "${BLUE}[3/6] 安装 PHP 依赖...${NC}"

    cd "$PROJECT_ROOT/code"

    if [ -f "composer.json" ]; then
        composer install --no-interaction --prefer-dist
        echo -e "${GREEN}✓ PHP 依赖安装完成${NC}"
    else
        echo -e "${RED}未找到 composer.json${NC}"
        exit 1
    fi
}

# 配置环境变量
setup_environment() {
    echo -e "${BLUE}[4/6] 配置环境变量...${NC}"

    cd "$PROJECT_ROOT/code"

    if [ -f ".env" ]; then
        echo -e "${YELLOW}.env 文件已存在${NC}"
        read -p "是否覆盖？(y/N): " overwrite
        if [ "$overwrite" != "y" ] && [ "$overwrite" != "Y" ]; then
            echo "保留现有配置"
            return 0
        fi
    fi

    if [ -f ".env.example" ]; then
        cp .env.example .env
        echo -e "${GREEN}✓ 已创建 .env 文件${NC}"
    else
        # 创建默认配置
        cat > .env << 'EOF'
APP_DEBUG = true

[DATABASE]
TYPE = mysql
HOST = 127.0.0.1
NAME = luzhi-aisoc
USER = root
PASS = root
PORT = 3306

[LLM]
API_URL = https://ark.cn-beijing.volces.com/api/v3/responses
API_KEY = your_api_key_here
MODEL = doubao-seed-2-0-mini-260215
EOF
        echo -e "${GREEN}✓ 已创建默认 .env 文件${NC}"
    fi

    echo ""
    echo -e "${YELLOW}请编辑 code/.env 文件配置以下内容：${NC}"
    echo "  1. DATABASE.PASS - MySQL 密码"
    echo "  2. LLM.API_KEY - 豆包 API Key"
    echo ""
}

# 初始化数据库
init_database() {
    echo -e "${BLUE}[5/6] 初始化数据库...${NC}"

    cd "$PROJECT_ROOT"

    # 从 .env 读取配置
    if [ -f "code/.env" ]; then
        source <(grep -E '^NAME|^USER|^PASS|^HOST|^PORT' code/.env | sed 's/ *= */=/g' | sed 's/\[DATABASE\]//g')
    fi

    DB_HOST="${HOST:-127.0.0.1}"
    DB_NAME="${NAME:-luzhi-aisoc}"
    DB_USER="${USER:-root}"
    DB_PASS="${PASS:-}"
    DB_PORT="${PORT:-3306}"

    echo "数据库配置："
    echo "  Host: $DB_HOST"
    echo "  Port: $DB_PORT"
    echo "  Name: $DB_NAME"
    echo "  User: $DB_USER"
    echo ""

    # 导入表结构
    if [ -f "sql/mysql_schema.sql" ]; then
        echo "导入表结构..."
        if [ -z "$DB_PASS" ]; then
            mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" < sql/mysql_schema.sql
        else
            mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" -p"$DB_PASS" < sql/mysql_schema.sql
        fi
        echo -e "${GREEN}✓ 表结构导入完成${NC}"
    fi

    # 导入测试数据
    if [ -f "sql/mysql_demo_data.sql" ]; then
        read -p "是否导入演示数据？(Y/n): " import_demo
        if [ "$import_demo" != "n" ] && [ "$import_demo" != "N" ]; then
            echo "导入演示数据..."
            if [ -z "$DB_PASS" ]; then
                mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" < sql/mysql_demo_data.sql
            else
                mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" -p"$DB_PASS" < sql/mysql_demo_data.sql
            fi
            echo -e "${GREEN}✓ 演示数据导入完成${NC}"
        fi
    fi
}

# 启动服务
start_service() {
    echo -e "${BLUE}[6/6] 启动服务...${NC}"

    cd "$PROJECT_ROOT/code"

    echo -e "${GREEN}安装完成！${NC}"
    echo ""
    echo "=========================================="
    echo -e "${GREEN}启动开发服务器：${NC}"
    echo "  cd code && php think run"
    echo ""
    echo -e "${GREEN}访问地址：${NC}"
    echo "  http://localhost:8000"
    echo ""
    echo -e "${YELLOW}注意事项：${NC}"
    echo "  1. 请确保已配置 code/.env 中的数据库密码"
    echo "  2. 请配置 code/.env 中的 LLM API Key"
    echo "=========================================="
    echo ""

    read -p "是否立即启动服务？(Y/n): " start_now
    if [ "$start_now" != "n" ] && [ "$start_now" != "N" ]; then
        echo ""
        echo -e "${CYAN}启动中... 按 Ctrl+C 停止${NC}"
        php think run --port 8000
    fi
}

# 主函数
main() {
    print_banner

    echo -e "${YELLOW}即将安装 AISOC 智能安全运营中心${NC}"
    echo ""

    check_dependencies
    start_docker_services
    install_php_dependencies
    setup_environment
    init_database
    start_service
}

# 运行主函数
main
