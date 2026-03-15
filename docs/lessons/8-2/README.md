# 8-2 处理节点日志与追溯链

**时长**：13分钟

---

## 一、为什么需要节点日志（2分钟）

### 1.1 问题场景

```
用户反馈："分析结果不对"

如何排查？
- 哪个环节出错了？
- 意图识别是否正确？
- SQL是否正确？
- 数据获取是否成功？
- LLM分析是否合理？
```

### 1.2 解决方案

```
记录每个处理节点的输入输出：

意图识别节点：
  输入：用户查询
  输出：识别的表和条件

SQL生成节点：
  输入：意图
  输出：SQL语句

数据获取节点：
  输入：SQL
  输出：查询结果

LLM分析节点：
  输入：聚合数据
  输出：分析结果
```

---

## 二、节点日志表结构回顾（3分钟）

```sql
CREATE TABLE `process_node_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL COMMENT '关联事件ID',
  `node_type` enum('intent_recognition','data_fetch','data_aggregate','llm_analysis'),
  `input_data` json NOT NULL COMMENT '节点输入数据',
  `output_data` json NOT NULL COMMENT '节点输出数据',
  `elapsed_ms` int unsigned NOT NULL DEFAULT '0' COMMENT '耗时(毫秒)',
  `status` enum('success','failed') DEFAULT 'success',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event_id` (`event_id`)
);
```

---

## 三、查询事件及日志（5分钟）

### 3.1 Model关联

```php
// app/model/OperationEvent.php
class OperationEvent extends Model
{
    public function nodeLogs()
    {
        return $this->hasMany(ProcessNodeLog::class, 'event_id');
    }
}
```

### 3.2 查询代码

```php
// 查询事件详情（包含所有节点日志）
$event = OperationEvent::with('nodeLogs')->find(1);
```

---

## 四、日志示例（3分钟）

```json
{
  "event_id": 1,
  "node_type": "intent_recognition",
  "input_data": {
    "user_query": "查询最近的暴力破解攻击"
  },
  "output_data": {
    "tables": ["hids_alarm"],
    "query_target": "暴力破解事件"
  },
  "elapsed_ms": 850
}
```

---

## 本节小结

- 节点日志记录每个处理环节的输入输出
- 支持问题排查、性能分析、审计追溯
- 通过Model关联轻松获取完整日志

---

## 下节预告

下一节我们将开发API接口和路由配置。
