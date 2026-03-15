# 9-1 控制器开发与路由配置

**时长**：15分钟

---

## 一、API接口设计（2分钟）

| 方法 | 路径 | 说明 |
|------|------|------|
| GET | / | 首页统计数据 |
| POST | /analyze | 提交分析查询 |
| GET | /events | 事件列表 |
| GET | /event/:id | 事件详情 |

---

## 二、控制器代码（8分钟）

```php
<?php
namespace app\controller;

use app\BaseController;
use app\service\AisocAnalysisService;
use app\model\OperationEvent;
use think\Request;
use think\response\Json;

class Index extends BaseController
{
    /**
     * 首页统计数据
     */
    public function index(): Json
    {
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

        return json([
            'code' => 200,
            'msg' => 'success',
            'data' => [
                'statistics' => [
                    'total_events' => $totalEvents,
                    'success_events' => $successEvents,
                    'critical_events' => $criticalEvents,
                    'high_events' => $highEvents,
                ],
                'trend' => $trend
            ]
        ]);
    }

    /**
     * 提交分析查询
     */
    public function analyze(Request $request, AisocAnalysisService $service): Json
    {
        $query = $request->post('query', '', 'trim');

        if (empty($query)) {
            return json(['code' => 400, 'msg' => '查询内容不能为空']);
        }

        try {
            $event = $service->analyze($query);
            return json([
                'code' => 200,
                'msg' => '分析完成',
                'data' => [
                    'event_id' => $event->id,
                    'event_title' => $event->event_title,
                    'event_level' => $event->event_level,
                    'analysis_result' => $event->analysis_result,
                    'suggestion' => $event->suggestion
                ]
            ]);
        } catch (\Exception $e) {
            return json(['code' => 500, 'msg' => '分析失败：' . $e->getMessage()]);
        }
    }

    /**
     * 事件列表
     */
    public function events(Request $request): Json
    {
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 20);
        $level = $request->get('level', '');

        $query = OperationEvent::order('created_at', 'desc');

        if ($level) {
            $query->where('event_level', $level);
        }

        $list = $query->paginate([
            'page' => $page,
            'list_rows' => $limit
        ]);

        return json([
            'code' => 200,
            'msg' => 'success',
            'data' => [
                'list' => $list->items(),
                'total' => $list->total(),
                'page' => $page,
                'limit' => $limit
            ]
        ]);
    }

    /**
     * 事件详情
     */
    public function eventDetail(int $id): Json
    {
        $event = OperationEvent::with('nodeLogs')->find($id);

        if (!$event) {
            return json(['code' => 404, 'msg' => '事件不存在']);
        }

        return json([
            'code' => 200,
            'msg' => 'success',
            'data' => $event
        ]);
    }
}
```

---

## 三、路由配置（5分钟）

```php
<?php
// route/app.php
use think\facade\Route;

// 首页统计数据
Route::get('/', 'index/index');

// 提交自然语言分析查询
Route::post('analyze', 'index/analyze');

// 事件列表
Route::get('events', 'index/events');

// 事件详情
Route::get('event/:id', 'index/eventDetail');
```

---

## 本节小结

- 控制器负责接收请求、返回响应
- 使用依赖注入获取Service
- 路由配置简洁明了

---

## 下节预告

下一节我们将进行接口测试和课程总结。
