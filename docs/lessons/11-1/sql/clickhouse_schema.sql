-- =====================================================
-- AISOC ClickHouse 表结构
-- 用于存储安全设备日志数据（大数据量场景）
-- =====================================================

CREATE DATABASE IF NOT EXISTS `luzhi-aisoc`;
USE `luzhi-aisoc`;

-- HIDS资产表
CREATE TABLE IF NOT EXISTS hids_asset (
    asset_id String,
    ip String,
    os String,
    hostname String,
    region String,
    create_time DateTime
) ENGINE = MergeTree()
ORDER BY (create_time, ip)
PARTITION BY toYYYYMM(create_time);

-- HIDS告警表
CREATE TABLE IF NOT EXISTS hids_alarm (
    alarm_id String,
    asset_ip String,
    alarm_type String,
    alarm_level String,
    alarm_content String,
    occur_time DateTime
) ENGINE = MergeTree()
ORDER BY (occur_time, asset_ip)
PARTITION BY toYYYYMM(occur_time);

-- HIDS基线检查表
CREATE TABLE IF NOT EXISTS hids_baseline (
    baseline_id String,
    asset_ip String,
    check_item String,
    check_result String,
    risk_level String,
    suggest String,
    check_time DateTime
) ENGINE = MergeTree()
ORDER BY (check_time, asset_ip)
PARTITION BY toYYYYMM(check_time);

-- HIDS漏洞表
CREATE TABLE IF NOT EXISTS hids_vulnerability (
    vuln_id String,
    asset_ip String,
    vuln_name String,
    vuln_level String,
    cvss_score Float32,
    discover_time DateTime
) ENGINE = MergeTree()
ORDER BY (discover_time, asset_ip)
PARTITION BY toYYYYMM(discover_time);

-- WAF攻击事件表
CREATE TABLE IF NOT EXISTS waf_attack_event (
    event_id String,
    src_ip String,
    dst_ip String,
    attack_type String,
    rule_id String,
    request_url String,
    occur_time DateTime
) ENGINE = MergeTree()
ORDER BY (occur_time, src_ip)
PARTITION BY toYYYYMM(occur_time);

-- NIDS攻击事件表
CREATE TABLE IF NOT EXISTS nids_attack_event (
    event_id String,
    src_ip String,
    src_port Int32,
    dst_ip String,
    dst_port Int32,
    protocol String,
    attack_type String,
    occur_time DateTime
) ENGINE = MergeTree()
ORDER BY (occur_time, src_ip)
PARTITION BY toYYYYMM(occur_time);

-- NIDS五元组流量表
CREATE TABLE IF NOT EXISTS nids_five_tuple (
    flow_id String,
    src_ip String,
    src_port Int32,
    dst_ip String,
    dst_port Int32,
    protocol String,
    bytes_in UInt64,
    bytes_out UInt64,
    start_time DateTime,
    end_time DateTime
) ENGINE = MergeTree()
ORDER BY (start_time, src_ip)
PARTITION BY toYYYYMM(start_time);

-- NIDS出网域名表
CREATE TABLE IF NOT EXISTS nids_outbound_domain (
    record_id String,
    asset_ip String,
    domain String,
    request_count UInt32,
    first_time DateTime,
    last_time DateTime
) ENGINE = MergeTree()
ORDER BY (last_time, asset_ip)
PARTITION BY toYYYYMM(last_time);

-- 蜜罐攻击日志表
CREATE TABLE IF NOT EXISTS honeypot_log (
    log_id String,
    src_ip String,
    honeypot_type String,
    attack_action String,
    payload String,
    occur_time DateTime
) ENGINE = MergeTree()
ORDER BY (occur_time, src_ip)
PARTITION BY toYYYYMM(occur_time);
