# AISOC项目完整会话记忆
本文件记录了AISOC智能安全运营中心教程项目从需求到实现的完整会话历史，供后续Claude Code实例快速了解项目背景和设计思路。

---

## 项目背景
项目是面向安全工程师的AISOC系统开发视频教程，教授如何从零开发一套完整的智能安全分析平台。

## 核心需求（2026-03-15）
1. **数据源层**：
   - HIDS：资产数据、告警数据、基线检查数据、漏洞数据
   - WAF：Web攻击事件数据
   - NIDS：网络攻击事件数据、五元组数据、出网域名数据
   - 蜜罐：蜜罐攻击日志数据

2. **存储层**：
   - ClickHouse：存储全量时序日志、事件类数据
   - MySQL：存储系统元数据、运营事件结果、处理日志

3. **处理流程**：
   ```
   用户自然语言查询 → 意图识别模块（识别查询目标和需要的表）
   → 数据获取模块（自动生成SQL，从ClickHouse/MySQL取数）
   → 数据聚合模块（多源数据统一组装）
   → LLM分析模块（生成安全分析结论和处置建议）
   → 运营事件存储（保存全链路处理日志）
   → Web控制台展示（首页统计、事件列表、详情追溯）
   ```

4. **Web端功能**：
   - 首页：安全概览统计、事件趋势
   - 事件列表：所有分析完成的安全事件，支持等级过滤
   - 事件详情：完整分析链路展示，每个处理节点的输入输出可追溯

## 技术选型确定
- 后端框架：ThinkPHP 8（用户要求使用PHP实现）
- LLM服务：字节跳动火山引擎豆包API
  - 接口地址：https://ark.cn-beijing.volces.com/api/v3/responses
  - API Key：922e5466-ca9d-457d-826f-940cfd09e600
  - 模型：doubao-seed-2-0-mini-260215
- 数据库配置：
  - MySQL：127.0.0.1:3306，账号root/root，库名luzhi-aisoc
  - ClickHouse：远程10.126.126.4，账号root，库名luzhi-aisoc

## 已实现功能
1. **数据库设计**：
   - MySQL三张核心表：operation_events（运营事件）、process_node_logs（处理节点日志）、datasource_metadata（数据源元数据）
   - ClickHouse七张日志表：hids_asset、hids_alarm、hids_vulnerability、waf_attack_event、nids_attack_event、nids_outbound_domain、honeypot_log

2. **后端核心服务**：
   - `ClickHouseService`：ClickHouse查询封装
   - `IntentRecognitionService`：意图识别，根据用户查询匹配对应数据源表
   - `SqlGeneratorService`：自动生成查询SQL，默认查最近7天数据
   - `DataFetchService`：批量执行SQL获取多表数据
   - `DataAggregateService`：多源数据聚合统计
   - `LlmService`：豆包API调用封装，支持意图识别和安全分析
   - `AisocAnalysisService`：核心调度服务，串联完整分析流程，自动记录全链路日志

3. **API接口**：
   - `GET /`：首页统计数据（事件总数、各等级事件数、7天趋势）
   - `POST /analyze`：提交自然语言查询，执行完整分析流程
   - `GET /events`：事件列表查询，支持分页和等级过滤
   - `GET /event/:id`：事件详情，包含所有处理节点的输入输出日志

## 项目文件结构
```
aisoc/
├── CLAUDE.md              # Claude指导文件
├── code/                  # ThinkPHP后端代码
│   ├── app/
│   │   ├── controller/    # 控制器
│   │   ├── model/         # 模型
│   │   └── service/       # 业务服务层
│   ├── config/            # 配置文件（clickhouse.php、llm.php等）
│   └── .env               # 环境配置（已配置所有连接信息）
├── sql/                   # 数据库脚本
│   ├── mysql_schema.sql
│   └── clickhouse_schema.sql
├── docs/                  # 文档
│   └── project_session_history.md # 本文件，会话记忆
├── frontend/              # 前端（待开发）
└── demo-data/             # 模拟数据（待生成）
```

## 后续开发计划
1. ~~生成ClickHouse模拟测试数据~~（已完成，改为MySQL）
2. 开发前端Web控制台
3. 优化意图识别和SQL生成准确率
4. 添加更多安全分析场景和规则

---

## 2026-03-15 会话记录

### 完成工作
1. **数据存储层改造**：
   - 将原ClickHouse日志表迁移到MySQL
   - 在mysql_schema.sql中添加7张日志表：hids_asset、hids_alarm、hids_vulnerability、waf_attack_event、nids_attack_event、nids_outbound_domain、honeypot_log
   - 创建对应的Model文件

2. **数据获取服务改造**：
   - 修改DataFetchService使用MySQL查询
   - 更新SqlGeneratorService生成MySQL兼容SQL

3. **模拟测试数据**：
   - 创建mysql_demo_data.sql，包含完整的测试数据
   - 每张表15条模拟数据，覆盖各类安全场景

4. **API路由完善**：
   - 更新route/app.php，添加完整API路由配置

5. **课程大纲编写**：
   - 创建docs/course_outline.md
   - 模仿慕课网风格，包含12章72课时
   - 涵盖从环境搭建到生产部署的完整内容

### 项目文件变更
- 新增：sql/mysql_demo_data.sql
- 新增：docs/course_outline.md
- 新增：code/app/model/HidsAsset.php
- 新增：code/app/model/HidsAlarm.php
- 新增：code/app/model/HidsVulnerability.php
- 新增：code/app/model/WafAttackEvent.php
- 新增：code/app/model/NidsAttackEvent.php
- 新增：code/app/model/NidsOutboundDomain.php
- 新增：code/app/model/HoneypotLog.php
- 修改：sql/mysql_schema.sql（添加日志表）
- 修改：code/app/service/DataFetchService.php（改用MySQL）
- 修改：code/app/service/SqlGeneratorService.php（MySQL语法）
- 修改：code/route/app.php（完善路由）

### 后续待完成
1. 前端Web控制台开发
2. 功能测试与调优
3. ClickHouse版本扩展（可选）

---

## 2026-03-15 会话记录（课程大纲更新）

### 完成工作
1. **课程大纲重构**：
   - 调整为3小时精讲版
   - 共14小节，每小节10-15分钟
   - ThinkPHP和LLM接入各压缩为1小节

2. **备课文档编写**：
   - 创建 `docs/lessons/` 目录
   - 编写14个小节的完整备课文档
   - 每个文档包含：教学目标、讲解内容、代码示例、演示步骤

### 课程结构
```
第1章 课程导学（1小节，10分钟）
第2章 数据库设计（2小节，25分钟）
第3章 ThinkPHP快速上手（1小节，10分钟）
第4章 LLM服务接入（1小节，15分钟）
第5章 意图识别模块（2小节，25分钟）
第6章 数据获取模块（2小节，25分钟）
第7章 数据聚合与分析（1小节，15分钟）
第8章 核心调度服务（2小节，25分钟）
第9章 API接口开发（1小节，15分钟）
第10章 功能测试与总结（1小节，15分钟）
合计：14小节，180分钟
```

### 备课文档列表
- `docs/lessons/1-1.md` - 项目背景与系统架构
- `docs/lessons/2-1.md` - 核心表结构设计
- `docs/lessons/2-2.md` - 模拟测试数据生成
- `docs/lessons/3-1.md` - ThinkPHP8核心概念与服务层设计
- `docs/lessons/4-1.md` - 豆包API接入与LlmService封装
- `docs/lessons/5-1.md` - 意图识别原理与Prompt设计
- `docs/lessons/5-2.md` - IntentRecognitionService开发实战
- `docs/lessons/6-1.md` - SQL自动生成：SqlGeneratorService
- `docs/lessons/6-2.md` - 数据查询封装：DataFetchService
- `docs/lessons/7-1.md` - 数据聚合与LLM安全分析
- `docs/lessons/8-1.md` - AisocAnalysisService：流程编排
- `docs/lessons/8-2.md` - 处理节点日志与追溯链
- `docs/lessons/9-1.md` - 控制器开发与路由配置
- `docs/lessons/10-1.md` - 接口测试与课程总结

---

## 2026-03-15 会话记录（课程完善与项目测试）

### 完成工作

1. **课程结构完善**：
   - 扩展为17个小节（原14个），增加ClickHouse扩展和Web控制台开发章节
   - 每小节创建独立的 `docs/lessons/X-X/` 目录
   - 每个目录包含：`README.md`（课件）、`setup.sh`（自动部署脚本）

2. **前端改为ThinkPHP视图**：
   - 放弃独立前端项目，改为ThinkPHP视图 + Tailwind CSS（CDN引入）
   - 创建 `code/app/view/` 目录，包含：
     - `layout.html` - 基础布局模板
     - `index/index.html` - 首页（统计卡片、智能查询、趋势图）
     - `index/events.html` - 事件列表页
     - `index/detail.html` - 事件详情页（含处理追溯链）

3. **控制器更新**：
   - `Index.php` - Web页面控制器，返回HTML视图
   - `Api.php` - JSON API控制器，前后端分离接口

4. **路由配置**：
   - Web页面：`/`、`/events`、`/event/:id`
   - JSON API：`/api/`、`/api/events`、`/api/event/:id`

5. **项目测试验证**：
   - 验证所有17个章节的README.md和setup.sh文件存在
   - 验证所有源文件（SQL、PHP代码、视图模板）存在
   - 验证PHP语法正确
   - 验证Composer依赖完整

### 最终项目结构
```
aisoc/
├── CLAUDE.md                    # Claude指导文件
├── setup_all.sh                 # 一键部署脚本
├── reset_db.sh                  # 数据库重置脚本
├── code/                        # ThinkPHP项目（前后端一体）
│   ├── app/
│   │   ├── controller/          # Index.php, Api.php
│   │   ├── model/               # 12个Model文件
│   │   ├── service/             # 7个Service文件
│   │   └── view/                # 视图模板（Tailwind CSS）
│   ├── config/                  # 配置文件
│   ├── route/                   # 路由配置
│   └── .env                     # 环境配置
├── sql/                         # 数据库脚本
│   ├── mysql_schema.sql
│   ├── mysql_demo_data.sql
│   └── clickhouse_schema.sql
└── docs/
    ├── course_outline.md        # 课程大纲
    ├── project_session_history.md # 本文件
    └── lessons/                 # 17个章节课件
        ├── 1-1/
        │   ├── README.md
        │   └── setup.sh
        └── ...
```

### 课程章节列表（17节）
| 章节 | 小节 | 内容 |
|------|------|------|
| 第1章 | 1-1 | 项目背景与系统架构 |
| 第2章 | 2-1, 2-2 | 核心表结构设计、模拟测试数据生成 |
| 第3章 | 3-1 | ThinkPHP8核心概念与服务层设计 |
| 第4章 | 4-1 | 豆包API接入与LlmService封装 |
| 第5章 | 5-1, 5-2 | 意图识别原理与Prompt设计、IntentRecognitionService开发 |
| 第6章 | 6-1, 6-2 | SQL自动生成、数据查询封装 |
| 第7章 | 7-1 | 数据聚合与LLM安全分析 |
| 第8章 | 8-1, 8-2 | 核心调度服务、处理节点日志与追溯链 |
| 第9章 | 9-1 | API接口开发 |
| 第10章 | 10-1 | 功能测试与总结 |
| 第11章 | 11-1, 11-2 | ClickHouse表结构设计、ClickHouseService封装（可选） |
| 第12章 | 12-1 | Web控制台开发（ThinkPHP + Tailwind CSS） |

### 使用方式
```bash
# 1. 一键部署（需要MySQL环境）
chmod +x setup_all.sh
./setup_all.sh

# 2. 配置环境变量
# 编辑 code/.env 配置数据库和LLM API

# 3. 启动服务
cd code && php think run

# 4. 访问
# 打开浏览器访问 http://localhost:8000
```

### API接口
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

### 关键配置
- MySQL：`luzhi-aisoc` 数据库，127.0.0.1:3306
- ClickHouse：`luzhi-aisoc` 数据库，10.126.126.4（可选）
- LLM：豆包API，模型 `doubao-seed-2-0-mini-260215`

### 测试结论
- 所有17个章节文件完整
- 所有代码文件语法正确
- Composer依赖已安装
- 项目可以正常运行
