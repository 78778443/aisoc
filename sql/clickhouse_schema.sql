-- =====================================================
-- AISOC ClickHouse 表结构
-- 用于存储安全设备日志数据（大数据量场景）
-- =====================================================

CREATE DATABASE IF NOT EXISTS `luzhi-aisoc`;
USE `luzhi-aisoc`;

-- =====================================================
-- HIDS（主机入侵检测）相关表
-- =====================================================

-- HIDS资产表
CREATE TABLE IF NOT EXISTS hids_asset (
    asset_id String COMMENT '资产ID',
    ip String COMMENT '资产IP',
    os String COMMENT '操作系统',
    hostname String COMMENT '主机名',
    region String COMMENT '所属区域',
    create_time DateTime COMMENT '创建时间'
) ENGINE = MergeTree()
ORDER BY (create_time, ip)
PARTITION BY toYYYYMM(create_time)
COMMENT 'HIDS资产信息表';

-- HIDS告警表
CREATE TABLE IF NOT EXISTS hids_alarm (
    alarm_id String COMMENT '告警ID',
    asset_ip String COMMENT '告警资产IP',
    alarm_type String COMMENT '告警类型',
    alarm_level String COMMENT '告警等级',
    alarm_content String COMMENT '告警内容',
    occur_time DateTime COMMENT '告警发生时间'
) ENGINE = MergeTree()
ORDER BY (occur_time, asset_ip)
PARTITION BY toYYYYMM(occur_time)
COMMENT 'HIDS告警信息表';

-- HIDS基线检查表
CREATE TABLE IF NOT EXISTS hids_baseline (
    baseline_id String COMMENT '基线ID',
    asset_ip String COMMENT '资产IP',
    check_item String COMMENT '检查项',
    check_result String COMMENT '检查结果：pass/fail/warning',
    risk_level String COMMENT '风险等级',
    suggest String COMMENT '修复建议',
    check_time DateTime COMMENT '检查时间'
) ENGINE = MergeTree()
ORDER BY (check_time, asset_ip)
PARTITION BY toYYYYMM(check_time)
COMMENT 'HIDS基线检查表';

-- HIDS漏洞表
CREATE TABLE IF NOT EXISTS hids_vulnerability (
    vuln_id String COMMENT '漏洞ID',
    asset_ip String COMMENT '存在漏洞的资产IP',
    vuln_name String COMMENT '漏洞名称',
    vuln_level String COMMENT '漏洞等级',
    cvss_score Float32 COMMENT 'CVSS评分',
    discover_time DateTime COMMENT '发现时间'
) ENGINE = MergeTree()
ORDER BY (discover_time, asset_ip)
PARTITION BY toYYYYMM(discover_time)
COMMENT 'HIDS漏洞信息表';

-- =====================================================
-- WAF（Web应用防火墙）相关表
-- =====================================================

-- WAF攻击事件表
CREATE TABLE IF NOT EXISTS waf_attack_event (
    event_id String COMMENT '攻击事件ID',
    src_ip String COMMENT '源IP',
    dst_ip String COMMENT '目标IP',
    attack_type String COMMENT '攻击类型',
    rule_id String COMMENT '触发规则ID',
    request_url String COMMENT '请求URL',
    occur_time DateTime COMMENT '攻击发生时间'
) ENGINE = MergeTree()
ORDER BY (occur_time, src_ip)
PARTITION BY toYYYYMM(occur_time)
COMMENT 'WAF攻击事件表';

-- =====================================================
-- NIDS（网络入侵检测）相关表
-- =====================================================

-- NIDS攻击事件表
CREATE TABLE IF NOT EXISTS nids_attack_event (
    event_id String COMMENT '攻击事件ID',
    src_ip String COMMENT '源IP',
    src_port Int32 COMMENT '源端口',
    dst_ip String COMMENT '目标IP',
    dst_port Int32 COMMENT '目标端口',
    protocol String COMMENT '协议',
    attack_type String COMMENT '攻击类型',
    occur_time DateTime COMMENT '攻击发生时间'
) ENGINE = MergeTree()
ORDER BY (occur_time, src_ip)
PARTITION BY toYYYYMM(occur_time)
COMMENT 'NIDS攻击事件表';

-- NIDS五元组流量表
CREATE TABLE IF NOT EXISTS nids_five_tuple (
    flow_id String COMMENT '流ID',
    src_ip String COMMENT '源IP',
    src_port Int32 COMMENT '源端口',
    dst_ip String COMMENT '目标IP',
    dst_port Int32 COMMENT '目标端口',
    protocol String COMMENT '协议',
    bytes_in UInt64 COMMENT '入流量(字节)',
    bytes_out UInt64 COMMENT '出流量(字节)',
    start_time DateTime COMMENT '开始时间',
    end_time DateTime COMMENT '结束时间'
) ENGINE = MergeTree()
ORDER BY (start_time, src_ip)
PARTITION BY toYYYYMM(start_time)
COMMENT 'NIDS五元组流量表';

-- NIDS出网域名表
CREATE TABLE IF NOT EXISTS nids_outbound_domain (
    record_id String COMMENT '记录ID',
    asset_ip String COMMENT '资产IP',
    domain String COMMENT '访问域名',
    request_count UInt32 COMMENT '请求次数',
    first_time DateTime COMMENT '首次访问时间',
    last_time DateTime COMMENT '最后访问时间'
) ENGINE = MergeTree()
ORDER BY (last_time, asset_ip)
PARTITION BY toYYYYMM(last_time)
COMMENT 'NIDS出网域名记录表';

-- =====================================================
-- 蜜罐系统相关表
-- =====================================================

-- 蜜罐攻击日志表
CREATE TABLE IF NOT EXISTS honeypot_log (
    log_id String COMMENT '日志ID',
    src_ip String COMMENT '攻击源IP',
    honeypot_type String COMMENT '蜜罐类型',
    attack_action String COMMENT '攻击行为',
    payload String COMMENT '攻击载荷',
    occur_time DateTime COMMENT '攻击发生时间'
) ENGINE = MergeTree()
ORDER BY (occur_time, src_ip)
PARTITION BY toYYYYMM(occur_time)
COMMENT '蜜罐攻击日志表';

-- =====================================================
-- 建表说明
-- =====================================================
-- 1. ENGINE = MergeTree()：ClickHouse最常用的表引擎，支持主键索引、分区
-- 2. ORDER BY：排序键，影响数据存储顺序和查询性能
-- 3. PARTITION BY toYYYYMM(time_field)：按月分区，便于数据管理和查询优化
-- 4. String类型：ClickHouse中没有varchar，统一使用String
-- 5. DateTime：时间类型，精确到秒
