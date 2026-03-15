# 10-1 接口测试与课程总结

**时长**：15分钟

---

## 一、环境准备（2分钟）

### 1.1 确认服务状态

```bash
# 1. 确认MySQL服务
mysql -u root -p -e "USE \`luzhi-aisoc\`; SHOW TABLES;"

# 2. 确认数据存在
mysql -u root -p -e "SELECT COUNT(*) FROM hids_alarm;"

# 3. 启动PHP服务
cd code
php think run
```

---

## 二、接口测试（8分钟）

### 2.1 测试首页统计

```bash
curl http://127.0.0.1:8000/
```

### 2.2 测试分析接口

```bash
curl -X POST http://127.0.0.1:8000/analyze \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "query=查询最近被暴力破解的服务器"
```

### 2.3 测试事件列表

```bash
curl http://127.0.0.1:8000/events
```

### 2.4 测试事件详情

```bash
curl http://127.0.0.1:8000/event/1
```

---

## 三、课程总结（5分钟）

### 3.1 核心架构回顾

```
用户自然语言查询
       ↓
┌─────────────────────────────────────┐
│  IntentRecognitionService           │  意图识别
└─────────────────────────────────────┘
       ↓
┌─────────────────────────────────────┐
│  SqlGeneratorService                │  SQL生成
└─────────────────────────────────────┘
       ↓
┌─────────────────────────────────────┐
│  DataFetchService                   │  数据获取
└─────────────────────────────────────┘
       ↓
┌─────────────────────────────────────┐
│  DataAggregateService               │  数据聚合
└─────────────────────────────────────┘
       ↓
┌─────────────────────────────────────┐
│  LlmService                         │  LLM分析
└─────────────────────────────────────┘
       ↓
┌─────────────────────────────────────┐
│  AisocAnalysisService               │  核心调度
└─────────────────────────────────────┘
```

### 3.2 项目文件清单

```
code/app/
├── controller/Index.php        # 4个API接口
├── model/
│   ├── OperationEvent.php      # 事件模型
│   ├── ProcessNodeLog.php      # 日志模型
│   └── DatasourceMetadata.php  # 元数据模型
└── service/
    ├── LlmService.php          # LLM调用
    ├── IntentRecognitionService.php
    ├── SqlGeneratorService.php
    ├── DataFetchService.php
    ├── DataAggregateService.php
    └── AisocAnalysisService.php
```

### 3.3 扩展方向

```
1. 前端开发
   - Vue 3 + Tailwind CSS
   - 首页仪表盘、事件列表、详情页

2. ClickHouse扩展
   - 大数据量时切换到ClickHouse

3. 更多安全场景
   - 威胁情报查询
   - 漏洞关联分析
```

---

## 课程结束

恭喜你完成了AISOC智能安全运营中心的开发！

继续探索的方向：
- 深入学习Prompt工程
- 了解更多安全运营知识
- 实践ClickHouse时序数据库
