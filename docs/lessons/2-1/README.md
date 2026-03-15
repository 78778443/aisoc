# 2-1 核心表结构设计

**时长**：12分钟

---

## 一、表结构概览（2分钟）

### 1.1 表分类

```
MySQL数据库：luzhi-aisoc
├── 业务表
│   ├── operation_events      # 运营事件主表
│   ├── process_node_logs     # 处理节点日志表
│   └── datasource_metadata   # 数据源元数据表
│
└── 日志数据表（安全设备数据）
    │
    ├── HIDS（主机入侵检测）
    │   ├── hids_asset            # 资产数据表
    │   ├── hids_alarm            # 告警数据表
    │   ├── hids_baseline         # 基线检查数据表
    │   └── hids_vulnerability    # 漏洞数据表
    │
    ├── WAF（Web应用防火墙）
    │   └── waf_attack_event      # Web攻击事件表
    │
    ├── NIDS（网络入侵检测）
    │   ├── nids_attack_event     # 网络攻击事件表
    │   ├── nids_five_tuple       # 五元组流量表
    │   └── nids_outbound_domain  # 出网域名表
    │
    └── 蜜罐系统
        └── honeypot_log          # 蜜罐攻击日志表
```

---

## 二、运营事件表设计（3分钟）

### 2.1 表结构SQL

```sql
CREATE TABLE `operation_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `event_title` varchar(255) NOT NULL COMMENT '事件标题（LLM生成）',
  `event_level` enum('low','medium','high','critical') NOT NULL DEFAULT 'medium' COMMENT '事件等级',
  `user_query` text NOT NULL COMMENT '用户原始查询内容',
  `analysis_result` text COMMENT 'LLM分析结果',
  `suggestion` text COMMENT '处置建议',
  `status` enum('pending','processing','success','failed') NOT NULL DEFAULT 'pending' COMMENT '处理状态',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event_level` (`event_level`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='运营事件主表';
```

### 2.2 字段说明

| 字段 | 说明 | 示例值 |
|------|------|--------|
| event_title | LLM生成的事件标题 | "服务器暴力破解攻击事件" |
| event_level | 事件等级 | critical/high/medium/low |
| user_query | 用户输入的原始查询 | "帮我查最近被暴力破解的服务器" |
| analysis_result | LLM分析结果 | JSON格式的详细分析 |
| suggestion | 处置建议 | "建议封禁攻击源IP..." |
| status | 处理状态 | processing/success/failed |

---

## 三、处理节点日志表（3分钟）

### 3.1 为什么需要节点日志？

```
问题：分析过程是黑盒，出问题无法排查

解决：记录每个处理节点的输入输出
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│ 意图识别     │ →   │ 数据获取     │ →   │ LLM分析     │
│ 输入/输出    │     │ 输入/输出    │     │ 输入/输出    │
└─────────────┘     └─────────────┘     └─────────────┘
      ↓                   ↓                   ↓
   全部记录到 process_node_logs 表
```

### 3.2 表结构SQL

```sql
CREATE TABLE `process_node_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL COMMENT '关联事件ID',
  `node_type` enum('intent_recognition','data_fetch','data_aggregate','llm_analysis') NOT NULL COMMENT '节点类型',
  `input_data` json NOT NULL COMMENT '节点输入数据',
  `output_data` json NOT NULL COMMENT '节点输出数据',
  `elapsed_ms` int unsigned NOT NULL DEFAULT '0' COMMENT '处理耗时(毫秒)',
  `status` enum('success','failed') NOT NULL DEFAULT 'success',
  `error_msg` text COMMENT '错误信息',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event_id` (`event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='处理节点日志表';
```

---

## 四、数据源元数据表（2分钟）

### 4.1 表结构SQL

```sql
CREATE TABLE `datasource_metadata` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `datasource_type` enum('hids','waf','nids','honeypot') NOT NULL COMMENT '数据源类型',
  `table_name` varchar(128) NOT NULL COMMENT '对应表名',
  `fields` json NOT NULL COMMENT '表字段信息',
  `description` text COMMENT '表描述',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_table_name` (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='数据源元数据表';
```

### 4.2 元数据的作用

```
元数据告诉LLM：
1. 有哪些表可以查询
2. 每个表有哪些字段
3. 每个字段的含义

这样LLM才能正确识别用户意图，生成正确的SQL
```

---

## 五、安全日志数据表（2分钟）

### 5.1 HIDS告警表

```sql
CREATE TABLE `hids_alarm` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `alarm_id` varchar(64) NOT NULL COMMENT '告警ID',
  `asset_ip` varchar(45) NOT NULL COMMENT '告警资产IP',
  `alarm_type` varchar(128) DEFAULT NULL COMMENT '告警类型',
  `alarm_level` enum('low','medium','high','critical') NOT NULL DEFAULT 'medium',
  `alarm_content` text COMMENT '告警内容',
  `occur_time` datetime NOT NULL COMMENT '告警发生时间',
  PRIMARY KEY (`id`),
  KEY `idx_asset_ip` (`asset_ip`),
  KEY `idx_occur_time` (`occur_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='HIDS告警信息表';
```

### 5.2 其他日志表

参见 sql/mysql_schema.sql 完整建表脚本

---

## 本节小结

- `operation_events`：存储最终分析结果
- `process_node_logs`：记录处理过程，支持追溯
- `datasource_metadata`：告诉LLM有哪些表和字段
- 安全日志表：模拟各类安全设备数据

---

## 下节预告

下一节我们将生成模拟测试数据，让系统有数据可查。
