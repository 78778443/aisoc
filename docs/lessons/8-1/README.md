# 8-1 AisocAnalysisService：流程编排

**时长**：12分钟

---

## 一、核心调度服务设计（3分钟）

### 1.1 流程编排

```
AisocAnalysisService负责串联所有服务：

1. 创建事件记录
2. 调用意图识别
3. 调用SQL生成
4. 调用数据获取
5. 调用数据聚合
6. 调用LLM分析
7. 更新事件结果
8. 记录每个节点的日志
```

### 1.2 依赖注入

```php
public function __construct(
    IntentRecognitionService $intentRecognitionService,
    SqlGeneratorService $sqlGeneratorService,
    DataFetchService $dataFetchService,
    DataAggregateService $dataAggregateService,
    LlmService $llmService
) {
    // ...
}
```

---

## 二、完整代码（7分钟）

```php
<?php
namespace app\service;

use app\model\OperationEvent;
use app\model\ProcessNodeLog;

class AisocAnalysisService
{
    protected $intentRecognitionService;
    protected $sqlGeneratorService;
    protected $dataFetchService;
    protected $dataAggregateService;
    protected $llmService;

    public function __construct(
        IntentRecognitionService $intentRecognitionService,
        SqlGeneratorService $sqlGeneratorService,
        DataFetchService $dataFetchService,
        DataAggregateService $dataAggregateService,
        LlmService $llmService
    ) {
        $this->intentRecognitionService = $intentRecognitionService;
        $this->sqlGeneratorService = $sqlGeneratorService;
        $this->dataFetchService = $dataFetchService;
        $this->dataAggregateService = $dataAggregateService;
        $this->llmService = $llmService;
    }

    public function analyze(string $userQuery): OperationEvent
    {
        // 1. 创建事件记录
        $event = new OperationEvent();
        $event->user_query = $userQuery;
        $event->status = 'processing';
        $event->save();

        try {
            // 2. 意图识别
            $startTime = microtime(true);
            $intent = $this->intentRecognitionService->recognize($userQuery);
            $this->saveNodeLog($event->id, 'intent_recognition', [
                'user_query' => $userQuery
            ], $intent, $startTime);

            // 3. 生成SQL
            $startTime = microtime(true);
            $sqlList = $this->sqlGeneratorService->generate($intent);
            $this->saveNodeLog($event->id, 'data_fetch', $intent, $sqlList, $startTime);

            // 4. 获取数据
            $startTime = microtime(true);
            $rawData = $this->dataFetchService->fetch($sqlList);
            $this->saveNodeLog($event->id, 'data_fetch', $sqlList, $rawData, $startTime);

            // 5. 数据聚合
            $startTime = microtime(true);
            $aggregatedData = $this->dataAggregateService->aggregate(
                $rawData, $intent['query_target']
            );
            $this->saveNodeLog($event->id, 'data_aggregate', $rawData, $aggregatedData, $startTime);

            // 6. LLM分析
            $startTime = microtime(true);
            $analysisResult = $this->llmService->analyzeSecurityData(
                $aggregatedData, $userQuery
            );
            $this->saveNodeLog($event->id, 'llm_analysis', $aggregatedData, $analysisResult, $startTime);

            // 7. 更新事件
            $event->event_title = $analysisResult['event_title'];
            $event->event_level = $analysisResult['event_level'];
            $event->analysis_result = $analysisResult['analysis_result'];
            $event->suggestion = $analysisResult['suggestion'];
            $event->status = 'success';
            $event->save();

        } catch (\Exception $e) {
            $event->status = 'failed';
            $event->analysis_result = '分析失败：' . $e->getMessage();
            $event->save();
            throw $e;
        }

        return $event;
    }

    protected function saveNodeLog($eventId, $nodeType, $input, $output, $startTime)
    {
        $log = new ProcessNodeLog();
        $log->event_id = $eventId;
        $log->node_type = $nodeType;
        $log->input_data = $input;
        $log->output_data = $output;
        $log->elapsed_ms = round((microtime(true) - $startTime) * 1000);
        $log->status = 'success';
        $log->save();
    }
}
```

---

## 本节小结

- AisocAnalysisService是核心调度服务
- 使用依赖注入获取其他服务
- 记录每个节点的处理日志

---

## 下节预告

下一节我们将深入了解处理节点日志的设计。
