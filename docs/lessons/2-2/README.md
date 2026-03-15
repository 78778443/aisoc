# 2-2 模拟测试数据生成

**时长**：13分钟

---

## 一、测试数据设计（2分钟）

### 1.1 数据量规划

```
测试数据用于演示和开发测试：

| 表名 | 数据量 | 说明 |
|------|--------|------|
| hids_asset | 10条 | 模拟10台服务器 |
| hids_alarm | 15条 | 各类告警事件 |
| hids_baseline | 10条 | 基线检查结果 |
| hids_vulnerability | 15条 | 漏洞信息 |
| waf_attack_event | 15条 | Web攻击事件 |
| nids_attack_event | 15条 | 网络攻击事件 |
| nids_five_tuple | 10条 | 流量数据 |
| nids_outbound_domain | 10条 | 出网域名 |
| honeypot_log | 15条 | 蜜罐日志 |
```

### 1.2 攻击场景设计

```
模拟真实攻击场景：

1. 攻击者 IP：45.33.32.156
   - SSH暴力破解
   - RDP暴力破解
   - Web扫描攻击

2. 攻击者 IP：185.220.101.34
   - MySQL暴力破解
   - Tor节点流量

3. 内部威胁：192.168.1.100
   - 内网端口扫描
   - 敏感文件访问
```

---

## 二、HIDS数据示例（3分钟）

### 2.1 资产数据

```sql
INSERT INTO `hids_asset` VALUES
('asset-001', '192.168.1.10', 'CentOS 7.9', 'web-server-01', '北京'),
('asset-002', '192.168.1.11', 'Ubuntu 20.04', 'db-server-01', '北京'),
('asset-003', '192.168.1.12', 'CentOS 8.0', 'app-server-01', '上海');
```

### 2.2 告警数据

```sql
INSERT INTO `hids_alarm` VALUES
('alarm-001', '192.168.1.10', '异常登录', 'high', '检测到来自异常IP的SSH登录'),
('alarm-002', '192.168.1.10', '恶意文件', 'critical', '检测到Webshell'),
('alarm-003', '192.168.1.11', '暴力破解', 'high', 'SSH暴力破解，失败100+次');
```

---

## 三、WAF/NIDS数据示例（3分钟）

### 3.1 WAF攻击事件

```sql
INSERT INTO `waf_attack_event` VALUES
('waf-001', '45.33.32.156', '192.168.1.10', 'SQL注入', 'rule-sqli-001', '/api/user?id=1\' OR 1=1--'),
('waf-002', '45.33.32.156', '192.168.1.10', 'XSS攻击', 'rule-xss-001', '/search?q=<script>alert(1)</script>');
```

### 3.2 NIDS攻击事件

```sql
INSERT INTO `nids_attack_event` VALUES
('nids-001', '45.33.32.156', 45678, '192.168.1.10', 22, 'TCP', 'SSH暴力破解'),
('nids-002', '185.220.101.34', 33456, '192.168.1.11', 3306, 'TCP', 'MySQL暴力破解');
```

---

## 四、导入测试数据（5分钟）

### 4.1 执行SQL脚本

```bash
mysql -u root -p luzhi-aisoc < sql/mysql_demo_data.sql
```

### 4.2 验证数据

```sql
-- 检查各表数据量
SELECT 'hids_asset' AS table_name, COUNT(*) AS count FROM hids_asset
UNION ALL SELECT 'hids_alarm', COUNT(*) FROM hids_alarm
UNION ALL SELECT 'hids_vulnerability', COUNT(*) FROM hids_vulnerability
UNION ALL SELECT 'waf_attack_event', COUNT(*) FROM waf_attack_event
UNION ALL SELECT 'nids_attack_event', COUNT(*) FROM nids_attack_event
UNION ALL SELECT 'honeypot_log', COUNT(*) FROM honeypot_log;
```

---

## 本节小结

- 测试数据模拟真实安全事件场景
- 包含多种攻击类型的告警数据
- 为后续开发和测试提供数据基础

---

## 下节预告

下一节我们将开始ThinkPHP后端开发，学习服务层设计。
