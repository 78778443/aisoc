<?php
namespace app\controller;

use app\BaseController;
use app\service\AisocAnalysisService;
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

        return View::fetch('index/index');
    }

    /**
     * 提交分析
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
     * 事件列表
     */
    public function events(Request $request)
    {
        $page = $request->get('page', 1);
        $level = $request->get('level', '');

        $query = OperationEvent::order('created_at', 'desc');

        if ($level) {
            $query->where('event_level', $level);
        }

        $list = $query->paginate([
            'page' => $page,
            'list_rows' => 20
        ]);

        View::assign('list', $list);
        View::assign('level', $level);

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
        foreach ($event->node_logs as $log) {
            if (is_string($log->input_data)) {
                $log->input_data = json_encode(json_decode($log->input_data, true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                $log->input_data = json_encode($log->input_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
            if (is_string($log->output_data)) {
                $log->output_data = json_encode(json_decode($log->output_data, true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                $log->output_data = json_encode($log->output_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
        }

        View::assign('event', $event);

        return View::fetch('index/detail');
    }
}
