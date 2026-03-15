<?php
namespace app\service;

use app\model\OperationEvent;
use app\model\ProcessNodeLog;
use think\facade\Config;

/**
 * 流式分析服务 - 支持SSE实时输出
 */
class StreamAnalysisService
{
    protected $intentRecognitionService;
    protected $sqlGeneratorService;
    protected $dataFetchService;
    protected $dataAggregateService;
    protected $llmService;

    // 节点名称映射
    protected $nodeNames = [
        'intent_recognition' => '意图识别',
        'data_fetch' => '数据获取',
        'data_aggregate' => '数据聚合',
        'llm_analysis' => 'LLM分析',
    ];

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
     * 发送SSE事件
     */
    protected function sendEvent(string $event, array $data)
    {
        echo "event: {$event}\n";
        echo "data: " . json_encode($data, JSON_UNESCAPED_UNICODE) . "\n\n";
        if (ob_get_level() > 0) {
            ob_flush();
        }
        flush();
    }

    /**
     * 流式分析 - 实时输出每个节点状态
     */
    public function analyzeWithStream(string $userQuery)
    {
        // 禁用调试输出
        Config::set(['type' => 'file'], 'trace');

        // 关闭输出缓冲
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        // 设置SSE响应头
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no');

        // 发送开始事件
        $this->sendEvent('start', [
            'message' => '开始分析...',
            'query' => $userQuery
        ]);

        // 1. 创建事件记录
        $event = new OperationEvent();
        $event->event_title = '分析中...';
        $event->event_level = 'medium';
        $event->user_query = $userQuery;
        $event->status = 'processing';
        $event->save();

        $eventId = $event->id;

        try {
            // 2. 意图识别
            $this->sendEvent('node_start', [
                'node' => 'intent_recognition',
                'nodeName' => $this->nodeNames['intent_recognition'],
                'message' => '正在识别查询意图...'
            ]);

            $startTime = microtime(true);
            $intent = $this->intentRecognitionService->recognize($userQuery);
            $elapsedMs = round((microtime(true) - $startTime) * 1000);

            $this->saveNodeLog($eventId, 'intent_recognition', ['user_query' => $userQuery], $intent, $startTime);

            if (empty($intent['tables'])) {
                throw new \Exception('无法识别查询意图，未找到匹配的数据源');
            }

            $this->sendEvent('node_complete', [
                'node' => 'intent_recognition',
                'nodeName' => $this->nodeNames['intent_recognition'],
                'elapsed_ms' => $elapsedMs,
                'output' => $intent,
                'message' => "识别完成，需要查询 {$intent['query_target']}"
            ]);

            // 3. 生成SQL
            $this->sendEvent('node_start', [
                'node' => 'sql_generation',
                'nodeName' => 'SQL生成',
                'message' => '正在生成查询SQL...'
            ]);

            $startTime = microtime(true);
            $sqlList = $this->sqlGeneratorService->generate($intent);
            $elapsedMs = round((microtime(true) - $startTime) * 1000);

            $this->sendEvent('node_complete', [
                'node' => 'sql_generation',
                'nodeName' => 'SQL生成',
                'elapsed_ms' => $elapsedMs,
                'output' => $sqlList,
                'message' => 'SQL生成完成'
            ]);

            // 4. 获取数据
            $this->sendEvent('node_start', [
                'node' => 'data_fetch',
                'nodeName' => $this->nodeNames['data_fetch'],
                'message' => '正在从数据源获取数据...'
            ]);

            $startTime = microtime(true);
            $rawData = $this->dataFetchService->fetch($sqlList);
            $elapsedMs = round((microtime(true) - $startTime) * 1000);

            $this->saveNodeLog($eventId, 'data_fetch', $sqlList, $rawData, $startTime);

            // 统计数据量
            $totalRecords = 0;
            foreach ($rawData as $table => $result) {
                if (isset($result['count'])) {
                    $totalRecords += $result['count'];
                }
            }

            $this->sendEvent('node_complete', [
                'node' => 'data_fetch',
                'nodeName' => $this->nodeNames['data_fetch'],
                'elapsed_ms' => $elapsedMs,
                'output' => ['tables' => array_keys($rawData), 'total_records' => $totalRecords],
                'message' => "获取完成，共 {$totalRecords} 条记录"
            ]);

            // 5. 数据聚合
            $this->sendEvent('node_start', [
                'node' => 'data_aggregate',
                'nodeName' => $this->nodeNames['data_aggregate'],
                'message' => '正在聚合分析数据...'
            ]);

            $startTime = microtime(true);
            $aggregatedData = $this->dataAggregateService->aggregate($rawData, $intent['query_target']);
            $elapsedMs = round((microtime(true) - $startTime) * 1000);

            $this->saveNodeLog($eventId, 'data_aggregate', [
                'raw_data' => $rawData,
                'query_target' => $intent['query_target']
            ], $aggregatedData, $startTime);

            $this->sendEvent('node_complete', [
                'node' => 'data_aggregate',
                'nodeName' => $this->nodeNames['data_aggregate'],
                'elapsed_ms' => $elapsedMs,
                'output' => ['summary' => '数据聚合完成'],
                'message' => '数据聚合完成'
            ]);

            // 6. LLM分析（流式输出）
            $this->sendEvent('node_start', [
                'node' => 'llm_analysis',
                'nodeName' => $this->nodeNames['llm_analysis'],
                'message' => '正在进行智能分析...'
            ]);

            $startTime = microtime(true);
            $analysisResult = $this->llmService->analyzeSecurityData($aggregatedData, $userQuery);
            $elapsedMs = round((microtime(true) - $startTime) * 1000);

            $this->saveNodeLog($eventId, 'llm_analysis', $aggregatedData, $analysisResult, $startTime);

            $this->sendEvent('node_complete', [
                'node' => 'llm_analysis',
                'nodeName' => $this->nodeNames['llm_analysis'],
                'elapsed_ms' => $elapsedMs,
                'output' => $analysisResult,
                'message' => '智能分析完成'
            ]);

            // 7. 更新事件结果
            $event->event_title = $analysisResult['event_title'];
            $event->event_level = $analysisResult['event_level'];
            $event->analysis_result = $analysisResult['analysis_result'];
            $event->suggestion = $analysisResult['suggestion'];
            $event->status = 'success';
            $event->save();

            // 发送完成事件
            $this->sendEvent('complete', [
                'event_id' => $eventId,
                'event_title' => $analysisResult['event_title'],
                'event_level' => $analysisResult['event_level'],
                'analysis_result' => $analysisResult['analysis_result'],
                'suggestion' => $analysisResult['suggestion'],
                'message' => '分析完成！'
            ]);

            // 干净退出，避免trace输出
            exit(0);

        } catch (\Exception $e) {
            $event->status = 'failed';
            $event->analysis_result = '分析失败：' . $e->getMessage();
            $event->save();

            $this->sendEvent('error', [
                'message' => '分析失败：' . $e->getMessage()
            ]);

            exit(1);
        }
    }

    /**
     * 保存节点日志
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
