-- =====================================================
-- AISOC MySQL 表结构
-- 数据库名：luzhi-aisoc
-- =====================================================

CREATE DATABASE IF NOT EXISTS `luzhi-aisoc` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `luzhi-aisoc`;

-- =====================================================
-- 业务表
-- =====================================================

-- 运营事件主表
CREATE TABLE IF NOT EXISTS `operation_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `event_title` varchar(255) NOT NULL COMMENT '事件标题',
  `event_level` enum('low','medium','high','critical') NOT NULL DEFAULT 'medium' COMMENT '事件等级',
  `user_query` text NOT NULL COMMENT '用户原始查询内容',
  `analysis_result` text COMMENT 'LLM分析结果',
  `suggestion` text COMMENT '处置建议',
  `status` enum('pending','processing','success','failed') NOT NULL DEFAULT 'pending' COMMENT '处理状态',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_event_level` (`event_level`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='运营事件主表';

-- 处理节点日志表
CREATE TABLE IF NOT EXISTS `process_node_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `event_id` bigint unsigned NOT NULL COMMENT '关联事件ID',
  `node_type` enum('intent_recognition','data_fetch','data_aggregate','llm_analysis') NOT NULL COMMENT '节点类型',
  `input_data` json NOT NULL COMMENT '节点输入数据',
  `output_data` json NOT NULL COMMENT '节点输出数据',
  `elapsed_ms` int unsigned NOT NULL DEFAULT '0' COMMENT '处理耗时(毫秒)',
  `status` enum('success','failed') NOT NULL DEFAULT 'success' COMMENT '处理状态',
  `error_msg` text COMMENT '错误信息',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_event_id` (`event_id`),
  KEY `idx_node_type` (`node_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='处理节点日志表';

-- 数据源元数据表
CREATE TABLE IF NOT EXISTS `datasource_metadata` (
  `id` int unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `datasource_type` enum('hids','waf','nids','honeypot') NOT NULL COMMENT '数据源类型',
  `table_name` varchar(128) NOT NULL COMMENT '对应表名',
  `fields` json NOT NULL COMMENT '表字段信息',
  `description` text COMMENT '表用途描述',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT '是否启用',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_table_name` (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='数据源元数据表';

-- =====================================================
-- HIDS（主机入侵检测）相关表
-- =====================================================

-- HIDS资产表
CREATE TABLE IF NOT EXISTS `hids_asset` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `asset_id` varchar(64) NOT NULL COMMENT '资产ID',
  `ip` varchar(45) NOT NULL COMMENT '资产IP',
  `os` varchar(128) DEFAULT NULL COMMENT '操作系统',
  `hostname` varchar(255) DEFAULT NULL COMMENT '主机名',
  `region` varchar(64) DEFAULT NULL COMMENT '所属区域',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_ip` (`ip`),
  KEY `idx_create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='HIDS资产信息表';

-- HIDS告警表
CREATE TABLE IF NOT EXISTS `hids_alarm` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `alarm_id` varchar(64) NOT NULL COMMENT '告警ID',
  `asset_ip` varchar(45) NOT NULL COMMENT '告警资产IP',
  `alarm_type` varchar(128) DEFAULT NULL COMMENT '告警类型',
  `alarm_level` enum('low','medium','high','critical') NOT NULL DEFAULT 'medium' COMMENT '告警等级',
  `alarm_content` text COMMENT '告警内容',
  `occur_time` datetime NOT NULL COMMENT '告警发生时间',
  PRIMARY KEY (`id`),
  KEY `idx_asset_ip` (`asset_ip`),
  KEY `idx_alarm_level` (`alarm_level`),
  KEY `idx_alarm_type` (`alarm_type`),
  KEY `idx_occur_time` (`occur_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='HIDS告警信息表';

-- HIDS基线检查表
CREATE TABLE IF NOT EXISTS `hids_baseline` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `baseline_id` varchar(64) NOT NULL COMMENT '基线ID',
  `asset_ip` varchar(45) NOT NULL COMMENT '资产IP',
  `check_item` varchar(255) DEFAULT NULL COMMENT '检查项',
  `check_result` enum('pass','fail','warning') NOT NULL DEFAULT 'fail' COMMENT '检查结果',
  `risk_level` enum('low','medium','high','critical') NOT NULL DEFAULT 'medium' COMMENT '风险等级',
  `suggest` text COMMENT '修复建议',
  `check_time` datetime NOT NULL COMMENT '检查时间',
  PRIMARY KEY (`id`),
  KEY `idx_asset_ip` (`asset_ip`),
  KEY `idx_check_result` (`check_result`),
  KEY `idx_risk_level` (`risk_level`),
  KEY `idx_check_time` (`check_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='HIDS基线检查表';

-- HIDS漏洞表
CREATE TABLE IF NOT EXISTS `hids_vulnerability` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `vuln_id` varchar(64) NOT NULL COMMENT '漏洞ID',
  `asset_ip` varchar(45) NOT NULL COMMENT '存在漏洞的资产IP',
  `vuln_name` varchar(255) DEFAULT NULL COMMENT '漏洞名称',
  `vuln_level` enum('low','medium','high','critical') NOT NULL DEFAULT 'medium' COMMENT '漏洞等级',
  `cvss_score` decimal(3,1) DEFAULT NULL COMMENT 'CVSS评分',
  `discover_time` datetime NOT NULL COMMENT '发现时间',
  PRIMARY KEY (`id`),
  KEY `idx_asset_ip` (`asset_ip`),
  KEY `idx_vuln_level` (`vuln_level`),
  KEY `idx_discover_time` (`discover_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='HIDS漏洞信息表';

-- =====================================================
-- WAF（Web应用防火墙）相关表
-- =====================================================

-- WAF攻击事件表
CREATE TABLE IF NOT EXISTS `waf_attack_event` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `event_id` varchar(64) NOT NULL COMMENT '攻击事件ID',
  `src_ip` varchar(45) NOT NULL COMMENT '源IP',
  `dst_ip` varchar(45) NOT NULL COMMENT '目标IP',
  `attack_type` varchar(128) DEFAULT NULL COMMENT '攻击类型',
  `rule_id` varchar(64) DEFAULT NULL COMMENT '触发规则ID',
  `request_url` varchar(2048) DEFAULT NULL COMMENT '请求URL',
  `occur_time` datetime NOT NULL COMMENT '攻击发生时间',
  PRIMARY KEY (`id`),
  KEY `idx_src_ip` (`src_ip`),
  KEY `idx_dst_ip` (`dst_ip`),
  KEY `idx_attack_type` (`attack_type`),
  KEY `idx_occur_time` (`occur_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='WAF攻击事件表';

-- =====================================================
-- NIDS（网络入侵检测）相关表
-- =====================================================

-- NIDS攻击事件表
CREATE TABLE IF NOT EXISTS `nids_attack_event` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `event_id` varchar(64) NOT NULL COMMENT '攻击事件ID',
  `src_ip` varchar(45) NOT NULL COMMENT '源IP',
  `src_port` int unsigned DEFAULT NULL COMMENT '源端口',
  `dst_ip` varchar(45) NOT NULL COMMENT '目标IP',
  `dst_port` int unsigned DEFAULT NULL COMMENT '目标端口',
  `protocol` varchar(32) DEFAULT NULL COMMENT '协议',
  `attack_type` varchar(128) DEFAULT NULL COMMENT '攻击类型',
  `occur_time` datetime NOT NULL COMMENT '攻击发生时间',
  PRIMARY KEY (`id`),
  KEY `idx_src_ip` (`src_ip`),
  KEY `idx_dst_ip` (`dst_ip`),
  KEY `idx_attack_type` (`attack_type`),
  KEY `idx_occur_time` (`occur_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='NIDS攻击事件表';

-- NIDS五元组流量表
CREATE TABLE IF NOT EXISTS `nids_five_tuple` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `flow_id` varchar(64) NOT NULL COMMENT '流ID',
  `src_ip` varchar(45) NOT NULL COMMENT '源IP',
  `src_port` int unsigned DEFAULT NULL COMMENT '源端口',
  `dst_ip` varchar(45) NOT NULL COMMENT '目标IP',
  `dst_port` int unsigned DEFAULT NULL COMMENT '目标端口',
  `protocol` varchar(32) DEFAULT NULL COMMENT '协议',
  `bytes_in` bigint unsigned DEFAULT '0' COMMENT '入流量(字节)',
  `bytes_out` bigint unsigned DEFAULT '0' COMMENT '出流量(字节)',
  `start_time` datetime NOT NULL COMMENT '开始时间',
  `end_time` datetime NOT NULL COMMENT '结束时间',
  PRIMARY KEY (`id`),
  KEY `idx_src_ip` (`src_ip`),
  KEY `idx_dst_ip` (`dst_ip`),
  KEY `idx_start_time` (`start_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='NIDS五元组流量表';

-- NIDS出网域名表
CREATE TABLE IF NOT EXISTS `nids_outbound_domain` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `record_id` varchar(64) NOT NULL COMMENT '记录ID',
  `asset_ip` varchar(45) NOT NULL COMMENT '资产IP',
  `domain` varchar(512) DEFAULT NULL COMMENT '访问域名',
  `request_count` int unsigned DEFAULT '1' COMMENT '请求次数',
  `first_time` datetime NOT NULL COMMENT '首次访问时间',
  `last_time` datetime NOT NULL COMMENT '最后访问时间',
  PRIMARY KEY (`id`),
  KEY `idx_asset_ip` (`asset_ip`),
  KEY `idx_domain` (`domain`(255)),
  KEY `idx_last_time` (`last_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='NIDS出网域名记录表';

-- =====================================================
-- 蜜罐系统相关表
-- =====================================================

-- 蜜罐攻击日志表
CREATE TABLE IF NOT EXISTS `honeypot_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `log_id` varchar(64) NOT NULL COMMENT '日志ID',
  `src_ip` varchar(45) NOT NULL COMMENT '攻击源IP',
  `honeypot_type` varchar(64) DEFAULT NULL COMMENT '蜜罐类型',
  `attack_action` varchar(255) DEFAULT NULL COMMENT '攻击行为',
  `payload` text COMMENT '攻击载荷',
  `occur_time` datetime NOT NULL COMMENT '攻击发生时间',
  PRIMARY KEY (`id`),
  KEY `idx_src_ip` (`src_ip`),
  KEY `idx_honeypot_type` (`honeypot_type`),
  KEY `idx_occur_time` (`occur_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='蜜罐攻击日志表';

-- =====================================================
-- 数据源元数据初始化
-- =====================================================

INSERT INTO `datasource_metadata` (`datasource_type`, `table_name`, `fields`, `description`) VALUES
('hids', 'hids_asset', '[{"name":"asset_id","type":"string","desc":"资产ID"},{"name":"ip","type":"string","desc":"资产IP"},{"name":"os","type":"string","desc":"操作系统"},{"name":"hostname","type":"string","desc":"主机名"},{"name":"region","type":"string","desc":"所属区域"},{"name":"create_time","type":"datetime","desc":"资产创建时间"}]', 'HIDS资产信息表'),
('hids', 'hids_alarm', '[{"name":"alarm_id","type":"string","desc":"告警ID"},{"name":"asset_ip","type":"string","desc":"告警资产IP"},{"name":"alarm_type","type":"string","desc":"告警类型"},{"name":"alarm_level","type":"string","desc":"告警等级"},{"name":"alarm_content","type":"string","desc":"告警内容"},{"name":"occur_time","type":"datetime","desc":"告警发生时间"}]', 'HIDS告警信息表'),
('hids', 'hids_baseline', '[{"name":"baseline_id","type":"string","desc":"基线ID"},{"name":"asset_ip","type":"string","desc":"资产IP"},{"name":"check_item","type":"string","desc":"检查项"},{"name":"check_result","type":"string","desc":"检查结果"},{"name":"risk_level","type":"string","desc":"风险等级"},{"name":"suggest","type":"string","desc":"修复建议"},{"name":"check_time","type":"datetime","desc":"检查时间"}]', 'HIDS基线检查表'),
('hids', 'hids_vulnerability', '[{"name":"vuln_id","type":"string","desc":"漏洞ID"},{"name":"asset_ip","type":"string","desc":"存在漏洞的资产IP"},{"name":"vuln_name","type":"string","desc":"漏洞名称"},{"name":"vuln_level","type":"string","desc":"漏洞等级"},{"name":"cvss_score","type":"float","desc":"CVSS评分"},{"name":"discover_time","type":"datetime","desc":"发现时间"}]', 'HIDS漏洞信息表'),
('waf', 'waf_attack_event', '[{"name":"event_id","type":"string","desc":"攻击事件ID"},{"name":"src_ip","type":"string","desc":"源IP"},{"name":"dst_ip","type":"string","desc":"目标IP"},{"name":"attack_type","type":"string","desc":"攻击类型"},{"name":"rule_id","type":"string","desc":"触发规则ID"},{"name":"request_url","type":"string","desc":"请求URL"},{"name":"occur_time","type":"datetime","desc":"攻击发生时间"}]', 'WAF攻击事件表'),
('nids', 'nids_attack_event', '[{"name":"event_id","type":"string","desc":"攻击事件ID"},{"name":"src_ip","type":"string","desc":"源IP"},{"name":"src_port","type":"int","desc":"源端口"},{"name":"dst_ip","type":"string","desc":"目标IP"},{"name":"dst_port","type":"int","desc":"目标端口"},{"name":"protocol","type":"string","desc":"协议"},{"name":"attack_type","type":"string","desc":"攻击类型"},{"name":"occur_time","type":"datetime","desc":"攻击发生时间"}]', 'NIDS攻击事件表'),
('nids', 'nids_five_tuple', '[{"name":"flow_id","type":"string","desc":"流ID"},{"name":"src_ip","type":"string","desc":"源IP"},{"name":"src_port","type":"int","desc":"源端口"},{"name":"dst_ip","type":"string","desc":"目标IP"},{"name":"dst_port","type":"int","desc":"目标端口"},{"name":"protocol","type":"string","desc":"协议"},{"name":"bytes_in","type":"long","desc":"入流量"},{"name":"bytes_out","type":"long","desc":"出流量"},{"name":"start_time","type":"datetime","desc":"开始时间"},{"name":"end_time","type":"datetime","desc":"结束时间"}]', 'NIDS五元组流量表'),
('nids', 'nids_outbound_domain', '[{"name":"record_id","type":"string","desc":"记录ID"},{"name":"asset_ip","type":"string","desc":"资产IP"},{"name":"domain","type":"string","desc":"访问域名"},{"name":"request_count","type":"int","desc":"请求次数"},{"name":"first_time","type":"datetime","desc":"首次访问时间"},{"name":"last_time","type":"datetime","desc":"最后访问时间"}]', 'NIDS出网域名记录表'),
('honeypot', 'honeypot_log', '[{"name":"log_id","type":"string","desc":"日志ID"},{"name":"src_ip","type":"string","desc":"攻击源IP"},{"name":"honeypot_type","type":"string","desc":"蜜罐类型"},{"name":"attack_action","type":"string","desc":"攻击行为"},{"name":"payload","type":"string","desc":"攻击载荷"},{"name":"occur_time","type":"datetime","desc":"攻击发生时间"}]', '蜜罐攻击日志表');
