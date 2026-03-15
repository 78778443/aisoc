# 3-1 ThinkPHP8核心概念与服务层设计

**时长**：10分钟

---

## 一、ThinkPHP8快速了解（2分钟）

### 1.1 目录结构

```
code/
├── app/                    # 应用目录
│   ├── controller/         # 控制器
│   ├── model/              # 模型
│   ├── service/            # 服务层（我们创建）
│   └── BaseController.php  # 基础控制器
├── config/                 # 配置文件
├── public/                 # 入口目录
├── route/                  # 路由
└── .env                    # 环境配置
```

### 1.2 核心概念

```
MVC + Service 架构：

Controller（控制器）
    ↓ 调用
Service（服务层）← 业务逻辑放这里
    ↓ 调用
Model（模型）← 数据操作放这里
    ↓ 操作
Database（数据库）
```

---

## 二、服务层设计（3分钟）

### 2.1 为什么需要服务层？

```
问题：业务逻辑写在控制器里

控制器臃肿，难以复用，难以测试

解决：抽取业务逻辑到服务层

┌─────────────┐
│ Controller  │ 只负责：接收请求、返回响应
└─────────────┘
       ↓
┌─────────────┐
│  Service    │ 负责：业务逻辑编排
└─────────────┘
       ↓
┌─────────────┐
│   Model     │ 负责：数据存取
└─────────────┘
```

### 2.2 AISOC服务层设计

```
app/service/
├── LlmService.php              # LLM调用服务
├── IntentRecognitionService.php # 意图识别服务
├── SqlGeneratorService.php      # SQL生成服务
├── DataFetchService.php         # 数据获取服务
├── DataAggregateService.php     # 数据聚合服务
├── AisocAnalysisService.php     # 核心调度服务
└── ClickHouseService.php        # ClickHouse服务（扩展）
```

---

## 三、Model设计（3分钟）

### 3.1 模型文件

```php
<?php
// app/model/OperationEvent.php
namespace app\model;

use think\Model;

class OperationEvent extends Model
{
    protected $name = 'operation_events';

    // 自动时间戳
    protected $autoWriteTimestamp = true;

    // 关联处理节点日志
    public function nodeLogs()
    {
        return $this->hasMany(ProcessNodeLog::class, 'event_id');
    }
}
```

### 3.2 模型列表

| 模型 | 对应表 | 说明 |
|------|--------|------|
| OperationEvent | operation_events | 运营事件 |
| ProcessNodeLog | process_node_logs | 处理节点日志 |
| DatasourceMetadata | datasource_metadata | 数据源元数据 |
| HidsAsset | hids_asset | HIDS资产 |
| HidsAlarm | hids_alarm | HIDS告警 |
| ... | ... | 其他日志表 |

---

## 四、依赖注入（2分钟）

### 4.1 ThinkPHP的依赖注入

```php
// 控制器中自动注入
public function analyze(Request $request, AisocAnalysisService $service)
{
    $query = $request->post('query');
    $event = $service->analyze($query);
    return json($event);
}
```

### 4.2 服务中注入其他服务

```php
class AisocAnalysisService
{
    protected $intentService;
    protected $dataFetchService;
    protected $llmService;

    // 构造函数自动注入
    public function __construct(
        IntentRecognitionService $intentService,
        DataFetchService $dataFetchService,
        LlmService $llmService
    ) {
        $this->intentService = $intentService;
        $this->dataFetchService = $dataFetchService;
        $this->llmService = $llmService;
    }
}
```

---

## 本节小结

- ThinkPHP8采用MVC + Service分层架构
- Service层负责业务逻辑，Controller负责请求响应
- Model负责数据存取
- 使用依赖注入解耦各层

---

## 下节预告

下一节我们将接入豆包API，封装LlmService服务。
