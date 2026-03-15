# AISOC智能安全运营中心开发实战

> 从零开发一套企业级智能安全分析平台（约4小时精讲版）

## 课程信息

| 项目 | 内容 |
|------|------|
| 课程时长 | 约4小时 |
| 课时数 | 16小节 |
| 每节时长 | 10-15分钟 |
| 难度级别 | 中级 |
| 技术栈 | PHP 8 + ThinkPHP 8 + MySQL 8 + ClickHouse + 豆包API + Tailwind CSS |

## 快速开始

```bash
# 1. 执行所有章节部署
chmod +x setup_all.sh
./setup_all.sh

# 2. 配置环境变量
# 编辑 code/.env 配置数据库和LLM API

# 3. 启动服务
cd code && php think run

# 4. 访问
# 打开浏览器访问 http://localhost:8000
```

---

## 课程大纲

### 第1章 课程导学

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 1-1 | 项目背景与系统架构 | 10分钟 | [docs/lessons/1-1](lessons/1-1) |

### 第2章 数据库设计

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 2-1 | 核心表结构设计 | 12分钟 | [docs/lessons/2-1](lessons/2-1) |
| 2-2 | 模拟测试数据生成 | 13分钟 | [docs/lessons/2-2](lessons/2-2) |

### 第3章 ThinkPHP快速上手

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 3-1 | ThinkPHP8核心概念与服务层设计 | 10分钟 | [docs/lessons/3-1](lessons/3-1) |

### 第4章 LLM服务接入

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 4-1 | 豆包API接入与LlmService封装 | 15分钟 | [docs/lessons/4-1](lessons/4-1) |

### 第5章 意图识别模块

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 5-1 | 意图识别原理与Prompt设计 | 12分钟 | [docs/lessons/5-1](lessons/5-1) |
| 5-2 | IntentRecognitionService开发实战 | 13分钟 | [docs/lessons/5-2](lessons/5-2) |

### 第6章 数据获取模块

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 6-1 | SQL自动生成：SqlGeneratorService | 12分钟 | [docs/lessons/6-1](lessons/6-1) |
| 6-2 | 数据查询封装：DataFetchService | 13分钟 | [docs/lessons/6-2](lessons/6-2) |

### 第7章 数据聚合与分析

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 7-1 | 数据聚合与LLM安全分析 | 15分钟 | [docs/lessons/7-1](lessons/7-1) |

### 第8章 核心调度服务

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 8-1 | AisocAnalysisService：流程编排 | 12分钟 | [docs/lessons/8-1](lessons/8-1) |
| 8-2 | 处理节点日志与追溯链 | 13分钟 | [docs/lessons/8-2](lessons/8-2) |

### 第9章 API接口开发

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 9-1 | 控制器开发与路由配置 | 15分钟 | [docs/lessons/9-1](lessons/9-1) |

### 第10章 功能测试与总结

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 10-1 | 接口测试与课程总结 | 15分钟 | [docs/lessons/10-1](lessons/10-1) |

### 第11章 ClickHouse扩展（可选）

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 11-1 | ClickHouse表结构设计与迁移 | 12分钟 | [docs/lessons/11-1](lessons/11-1) |
| 11-2 | ClickHouseService封装与数据查询 | 13分钟 | [docs/lessons/11-2](lessons/11-2) |

### 第12章 Web控制台开发

| 小节 | 名称 | 时长 | 目录 |
|------|------|------|------|
| 12-1 | ThinkPHP视图开发与Tailwind CSS | 15分钟 | [docs/lessons/12-1](lessons/12-1) |

---

## 课程时长统计

| 章节 | 小节数 | 时长 |
|------|--------|------|
| 第1章 课程导学 | 1 | 10分钟 |
| 第2章 数据库设计 | 2 | 25分钟 |
| 第3章 ThinkPHP | 1 | 10分钟 |
| 第4章 LLM接入 | 1 | 15分钟 |
| 第5章 意图识别 | 2 | 25分钟 |
| 第6章 数据获取 | 2 | 25分钟 |
| 第7章 数据聚合 | 1 | 15分钟 |
| 第8章 核心调度 | 2 | 25分钟 |
| 第9章 API开发 | 1 | 15分钟 |
| 第10章 测试总结 | 1 | 15分钟 |
| 第11章 ClickHouse扩展 | 2 | 25分钟 |
| 第12章 Web控制台 | 1 | 15分钟 |
| **合计** | **17** | **230分钟** |

---

## 目录结构

```
aisoc/
├── code/                    # ThinkPHP项目（前后端一体）
│   ├── app/
│   │   ├── controller/      # 控制器
│   │   ├── model/           # 模型
│   │   ├── service/         # 服务层
│   │   └── view/            # 视图模板（Tailwind CSS）
│   ├── config/              # 配置文件
│   ├── route/               # 路由
│   └── public/              # 入口
├── sql/                     # 数据库脚本
│   ├── mysql_schema.sql
│   ├── mysql_demo_data.sql
│   └── clickhouse_schema.sql
├── docs/
│   ├── course_outline.md    # 课程大纲
│   └── lessons/             # 各章节内容
│       ├── 1-1/
│       │   ├── README.md    # 课件
│       │   ├── code/        # 代码
│       │   ├── sql/         # SQL脚本
│       │   └── setup.sh     # 部署脚本
│       └── ...
├── setup_all.sh             # 一键部署脚本
└── reset_db.sh              # 数据库重置脚本
```

---

## 系统架构

```
用户自然语言查询 → 意图识别 → 数据获取 → 数据聚合 → LLM分析 → 结果存储 → Web展示
```

### 数据存储层

| 存储 | 用途 |
|------|------|
| MySQL | 业务数据（事件、元数据） |
| ClickHouse | 日志数据（大数据量场景） |

### 数据源层

| 数据源 | 表 |
|--------|-----|
| HIDS | hids_asset, hids_alarm, hids_baseline, hids_vulnerability |
| WAF | waf_attack_event |
| NIDS | nids_attack_event, nids_five_tuple, nids_outbound_domain |
| 蜜罐 | honeypot_log |

---

## API接口

| 方法 | 路径 | 说明 |
|------|------|------|
| GET | / | 首页（Web页面） |
| POST | /analyze | 提交分析查询 |
| GET | /events | 事件列表（Web页面） |
| GET | /event/:id | 事件详情（Web页面） |
| GET | /api/ | 首页统计（JSON） |
| POST | /api/analyze | 分析接口（JSON） |
| GET | /api/events | 事件列表（JSON） |
| GET | /api/event/:id | 事件详情（JSON） |

---

*课程大纲版本：v5.0*
*更新日期：2026-03-15*
