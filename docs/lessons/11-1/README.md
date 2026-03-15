# 11-1 ClickHouse表结构设计与迁移

**时长**：12分钟

---

## 一、为什么选择ClickHouse（3分钟）

### 1.1 MySQL的局限性

```
场景：安全设备日志量

- HIDS告警：每天 10万+ 条
- WAF攻击事件：每天 50万+ 条
- NIDS五元组：每天 100万+ 条

MySQL问题：
1. 查询慢：单表千万级数据，查询需要数秒
2. 存储膨胀：行式存储，占用空间大
3. 写入瓶颈：大量写入影响查询性能
```

### 1.2 ClickHouse优势

| 特性 | MySQL | ClickHouse |
|------|-------|------------|
| 存储方式 | 行式存储 | 列式存储 |
| 查询性能 | 千万级变慢 | 亿级秒出 |
| 压缩比 | 一般 | 10:1 高压缩 |

---

## 二、表结构设计（5分钟）

```sql
-- HIDS告警表（ClickHouse版本）
CREATE TABLE hids_alarm (
    alarm_id String,
    asset_ip String,
    alarm_type String,
    alarm_level String,
    alarm_content String,
    occur_time DateTime
) ENGINE = MergeTree()
ORDER BY (occur_time, asset_ip)
PARTITION BY toYYYYMM(occur_time);
```

---

## 三、部署与使用（4分钟）

```bash
# Docker部署
docker run -d --name clickhouse-server \
  -p 8123:8123 -p 9000:9000 \
  clickhouse/clickhouse-server

# 执行建表脚本
clickhouse-client < sql/clickhouse_schema.sql
```

---

## 本节小结

- ClickHouse适合大数据量的日志分析场景
- 使用MergeTree引擎，按时间分区
- 列式存储，查询性能优异

---

## 下节预告

下一节我们将封装ClickHouseService。
