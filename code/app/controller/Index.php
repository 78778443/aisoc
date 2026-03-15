<?php
namespace app\controller;

use app\BaseController;
use app\service\AisocAnalysisService;
use app\service\StreamAnalysisService;
use app\model\OperationEvent;
use think\Request;
use think\facade\View;

class Index extends BaseController
{
    /**
     * 首页
     */
    public function index(Request $request)
    {
        // 统计数据
        $totalEvents = OperationEvent::count();
        $successEvents = OperationEvent::where('status', 'success')->count();
        $criticalEvents = OperationEvent::where('event_level', 'critical')->count();
        $highEvents = OperationEvent::where('event_level', 'high')->count();

        // 最近7天趋势
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} day"));
            $count = OperationEvent::whereDay('created_at', $date)->count();
            $trend[$date] = $count;
        }

        View::assign('stats', [
            'total_events' => $totalEvents,
            'success_events' => $successEvents,
            'critical_events' => $criticalEvents,
            'high_events' => $highEvents,
        ]);
        View::assign('trend', $trend);

        // 设置布局
        View::layout('layout');
        return View::fetch('index/index');
    }

    /**
     * 提交分析（普通模式）
     */
    public function analyze(Request $request, AisocAnalysisService $service)
    {
        $query = $request->post('query', '', 'trim');

        if (empty($query)) {
            return redirect('/')->with('error', '查询内容不能为空');
        }

        try {
            $event = $service->analyze($query);
            return redirect('/event/' . $event->id);
        } catch (\Exception $e) {
            return redirect('/')->with('error', '分析失败：' . $e->getMessage());
        }
    }

    /**
     * 流式分析接口（SSE）
     */
    public function streamAnalyze(Request $request, StreamAnalysisService $service)
    {
        $query = $request->get('query', '', 'trim');

        if (empty($query)) {
            return json(['code' => 400, 'msg' => '查询内容不能为空']);
        }

        // 执行流式分析
        $service->analyzeWithStream($query);
    }

    /**
     * 事件列表
     */
    public function events(Request $request)
    {
        $page = $request->get('page', 1);
        $level = $request->get('level', '');
        $status = $request->get('status', '');
        $q = $request->get('q', '', 'trim');

        $query = OperationEvent::order('created_at', 'desc');

        if ($level) {
            $query->where('event_level', $level);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($q) {
            $query->where('event_title', 'like', "%{$q}%");
        }

        $list = $query->paginate([
            'page' => $page,
            'list_rows' => 20
        ]);

        View::assign('list', $list);
        View::assign('level', $level);

        View::layout('layout');
        return View::fetch('index/events');
    }

    /**
     * 事件详情
     */
    public function detail(int $id)
    {
        $event = OperationEvent::with('nodeLogs')->find($id);

        if (!$event) {
            return redirect('/events')->with('error', '事件不存在');
        }

        // 格式化JSON数据
        $nodeLogs = [];
        foreach ($event->node_logs as $log) {
            $inputData = $log->input_data;
            $outputData = $log->output_data;

            if (is_string($inputData)) {
                $inputData = json_encode(json_decode($inputData, true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                $inputData = json_encode($inputData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
            if (is_string($outputData)) {
                $outputData = json_encode(json_decode($outputData, true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                $outputData = json_encode($outputData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }

            $nodeLogs[] = [
                'id' => $log->id,
                'node_type' => $log->node_type,
                'input_data' => $inputData,
                'output_data' => $outputData,
                'elapsed_ms' => $log->elapsed_ms,
                'elapsed_time' => $log->elapsed_ms >= 1000
                    ? round($log->elapsed_ms / 1000, 1) . '秒'
                    : $log->elapsed_ms . 'ms',
                'status' => $log->status,
            ];
        }

        $eventData = $event->toArray();
        $eventData['node_logs'] = $nodeLogs;

        View::assign('event', $eventData);

        View::layout('layout');
        return View::fetch('index/detail');
    }
}
