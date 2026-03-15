<?php
namespace app\service;

use app\model\OperationEvent;
use app\model\ProcessNodeLog;

class AisocAnalysisService
{
    protected IntentRecognitionService $intentRecognitionService;
    protected SqlGeneratorService $sqlGeneratorService;
    protected DataFetchService $dataFetchService;
    protected DataAggregateService $dataAggregateService;
    protected LlmService $llmService;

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

    /**
     * 执行完整的AISOC分析流程
     * @param string $userQuery 用户查询
     * @return OperationEvent 事件对象
     * @throws \Exception
     */
    public function analyze(string $userQuery): OperationEvent
    {
        // 1. 创建事件记录
        $event = new OperationEvent();
        $event->user_query = $userQuery;
        $event->event_title = '分析中...';
        $event->status = 'processing';
        $event->save();

        try {
            // 2. 意图识别
            $startTime = microtime(true);
            $intent = $this->intentRecognitionService->recognize($userQuery);
            $this->saveNodeLog($event->id, 'intent_recognition', [
                'user_query' => $userQuery
            ], $intent, $startTime);

            if (empty($intent['tables'])) {
                throw new \Exception('无法识别查询意图，未找到匹配的数据源');
            }

            // 3. 生成SQL
            $startTime = microtime(true);
            $sqlList = $this->sqlGeneratorService->generate($intent);
            $this->saveNodeLog($event->id, 'data_fetch', [
                'intent' => $intent
            ], $sqlList, $startTime);

            // 4. 获取数据
            $startTime = microtime(true);
            $rawData = $this->dataFetchService->fetch($sqlList);
            $this->saveNodeLog($event->id, 'data_fetch', $sqlList, $rawData, $startTime);

            // 5. 数据聚合
            $startTime = microtime(true);
            $aggregatedData = $this->dataAggregateService->aggregate(
                $rawData,
                $intent['query_target'] ?? ''
            );
            $this->saveNodeLog($event->id, 'data_aggregate', [
                'raw_data_summary' => array_keys($rawData)
            ], $aggregatedData, $startTime);

            // 6. LLM分析
            $startTime = microtime(true);
            $analysisResult = $this->llmService->analyzeSecurityData(
                $aggregatedData,
                $userQuery
            );
            $this->saveNodeLog($event->id, 'llm_analysis', $aggregatedData, $analysisResult, $startTime);

            // 7. 更新事件结果
            $event->event_title = $analysisResult['event_title'] ?? '安全分析结果';
            $event->event_level = $analysisResult['event_level'] ?? 'medium';
            $event->analysis_result = $analysisResult['analysis_result'] ?? '';
            $event->suggestion = $analysisResult['suggestion'] ?? '';
            $event->status = 'success';
            $event->save();

        } catch (\Exception $e) {
            $event->status = 'failed';
            $event->analysis_result = '分析失败：' . $e->getMessage();
            $event->save();

            // 记录错误日志
            $this->saveNodeLog($event->id, 'llm_analysis', [], [
                'error' => $e->getMessage()
            ], microtime(true), 'failed');

            throw $e;
        }

        return $event;
    }

    /**
     * 保存处理节点日志
     */
    protected function saveNodeLog(
        int $eventId,
        string $nodeType,
        $input,
        $output,
        float $startTime,
        string $status = 'success'
    ): void {
        $log = new ProcessNodeLog();
        $log->event_id = $eventId;
        $log->node_type = $nodeType;
        $log->input_data = $input;
        $log->output_data = $output;
        $log->elapsed_ms = round((microtime(true) - $startTime) * 1000);
        $log->status = $status;
        $log->save();
    }
}
