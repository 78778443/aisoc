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

    /**
     * 执行完整的AISOC分析流程
     * @param string $userQuery
     * @return OperationEvent
     */
    public function analyze(string $userQuery)
    {
        // 1. 创建事件记录
        $event = new OperationEvent();
        $event->event_title = '分析中...';
        $event->event_level = 'medium';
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
            $aggregatedData = $this->dataAggregateService->aggregate($rawData, $intent['query_target']);
            $this->saveNodeLog($event->id, 'data_aggregate', [
                'raw_data' => $rawData,
                'query_target' => $intent['query_target']
            ], $aggregatedData, $startTime);

            // 6. LLM分析
            $startTime = microtime(true);
            $analysisResult = $this->llmService->analyzeSecurityData($aggregatedData, $userQuery);
            $this->saveNodeLog($event->id, 'llm_analysis', $aggregatedData, $analysisResult, $startTime);

            // 7. 更新事件结果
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

    /**
     * 保存节点日志
     * @param int $eventId
     * @param string $nodeType
     * @param mixed $input
     * @param mixed $output
     * @param float $startTime
     * @throws \Exception
     */
    protected function saveNodeLog(int $eventId, string $nodeType, $input, $output, float $startTime)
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
