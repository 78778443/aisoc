# 5-1 意图识别原理与Prompt设计

**时长**：12分钟

---

## 一、什么是意图识别（3分钟）

### 1.1 定义

```
意图识别：理解用户自然语言查询，确定用户要做什么

示例：
用户输入："查询最近被暴力破解的服务器"
识别结果：
  - 需要查询的表：hids_alarm
  - 查询目标：暴力破解事件
  - 过滤条件：告警类型=暴力破解，时间范围=最近
```

### 1.2 传统方式 vs LLM方式

```
传统方式：
- 关键词匹配
- 规则引擎
- 需要大量人工维护

LLM方式：
- 自然语言理解
- 上下文推理
- 自动泛化
```

---

## 二、Prompt设计原则（4分钟）

### 2.1 Prompt结构

```
一个好的Prompt包含：

1. 角色定义
   "你是一个安全运营中心的查询意图识别助手"

2. 任务说明
   "根据用户的自然语言查询，识别需要查询的数据源表"

3. 可用资源
   提供所有可用表的元数据信息

4. 输出格式
   指定JSON格式的输出结构

5. 约束条件
   "只返回JSON，不要其他内容"
```

### 2.2 意图识别Prompt示例

```
你是一个安全运营中心的查询意图识别助手，根据用户的自然语言查询，
识别需要查询的数据源表和查询目标。

可用数据源列表：
- 表名：hids_alarm，类型：hids，描述：HIDS告警信息表
  字段：alarm_id, asset_ip, alarm_type, alarm_level, occur_time
- 表名：waf_attack_event，类型：waf，描述：WAF攻击事件表
  字段：event_id, src_ip, dst_ip, attack_type, occur_time
- 表名：nids_attack_event，类型：nids，描述：NIDS攻击事件表
  字段：event_id, src_ip, dst_ip, attack_type, occur_time

用户查询：查询最近被暴力破解的服务器

请返回JSON格式结果，包含：
1. tables：需要查询的表名数组
2. query_target：查询目标的文字描述
3. filter_conditions：需要的过滤条件描述

只返回JSON，不要其他内容。
```

---

## 三、输出格式设计（3分钟）

### 3.1 JSON输出结构

```json
{
    "tables": ["hids_alarm"],
    "query_target": "暴力破解事件",
    "filter_conditions": "告警类型为暴力破解，时间范围为最近7天"
}
```

### 3.2 多表查询示例

```
用户查询："查看IP 45.33.32.156的所有攻击行为"

识别结果：
{
    "tables": ["hids_alarm", "waf_attack_event", "nids_attack_event", "honeypot_log"],
    "query_target": "指定IP的攻击行为",
    "filter_conditions": "源IP或资产IP为45.33.32.156"
}
```

---

## 本节小结

- 意图识别是将自然语言转换为结构化查询的关键
- Prompt设计需要：角色定义、任务说明、资源列表、输出格式
- 输出JSON格式便于后续处理

---

## 下节预告

下一节我们将开发IntentRecognitionService。
