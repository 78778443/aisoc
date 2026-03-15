# 12-1 ThinkPHP视图开发与Tailwind CSS

**时长**：15分钟

---

## 一、ThinkPHP视图介绍（2分钟）

### 1.1 前后端一体化

```
ThinkPHP支持原生PHP模板，无需前端框架：

code/app/view/
├── index/
│   ├── index.html      # 首页
│   ├── events.html     # 事件列表
│   └── detail.html     # 事件详情
└── layout.html         # 布局模板
```

### 1.2 Tailwind CSS

```
Tailwind CSS是原子化CSS框架：

- 直接在HTML中使用class
- 无需写自定义CSS
- 通过CDN引入即可使用
```

---

## 二、布局模板（3分钟）

```html
<!-- app/view/layout.html -->
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AISOC 智能安全运营中心</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- 导航栏 -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-bold hover:text-blue-200">
                AISOC 智能安全运营中心
            </a>
            <div class="space-x-6">
                <a href="/" class="hover:text-blue-200">首页</a>
                <a href="/events" class="hover:text-blue-200">事件列表</a>
            </div>
        </div>
    </nav>

    <!-- 主内容区 -->
    <main class="max-w-7xl mx-auto px-4 py-6">
        {__CONTENT__}
    </main>

    <!-- 页脚 -->
    <footer class="text-center text-gray-500 py-4 text-sm">
        AISOC 智能安全运营中心 © 2026
    </footer>
</body>
</html>
```

---

## 三、首页视图（5分钟）

```html
<!-- app/view/index/index.html -->
{extend name="layout" /}

{block name="content"}
<!-- 统计卡片 -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="text-3xl font-bold text-blue-600">{$stats.total_events}</div>
        <div class="text-gray-500 mt-1">总事件数</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="text-3xl font-bold text-red-600">{$stats.critical_events}</div>
        <div class="text-gray-500 mt-1">严重事件</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="text-3xl font-bold text-orange-600">{$stats.high_events}</div>
        <div class="text-gray-500 mt-1">高危事件</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="text-3xl font-bold text-green-600">{$stats.success_events}</div>
        <div class="text-gray-500 mt-1">已处理</div>
    </div>
</div>

<!-- 查询区域 -->
<div class="bg-white p-6 rounded-lg shadow mb-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">智能安全分析</h2>
    <form action="/analyze" method="post">
        <div class="flex gap-4">
            <input
                type="text"
                name="query"
                placeholder="输入自然语言查询，如：查询最近被暴力破解的服务器"
                class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
            />
            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                分析
            </button>
        </div>
    </form>
    <div class="mt-4 flex flex-wrap gap-2">
        <span class="text-gray-500 text-sm">快捷查询：</span>
        <a href="?q=查询暴力破解" class="text-sm px-3 py-1 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200">查询暴力破解</a>
        <a href="?q=查看高危漏洞" class="text-sm px-3 py-1 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200">查看高危漏洞</a>
        <a href="?q=分析异常外联" class="text-sm px-3 py-1 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200">分析异常外联</a>
    </div>
</div>
{/block}
```

---

## 四、控制器修改（5分钟）

```php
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
    public function index()
    {
        $totalEvents = OperationEvent::count();
        $successEvents = OperationEvent::where('status', 'success')->count();
        $criticalEvents = OperationEvent::where('event_level', 'critical')->count();
        $highEvents = OperationEvent::where('event_level', 'high')->count();

        View::assign('stats', [
            'total_events' => $totalEvents,
            'success_events' => $successEvents,
            'critical_events' => $criticalEvents,
            'high_events' => $highEvents,
        ]);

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

        View::assign('event', $event);

        return View::fetch('index/detail');
    }
}
```

---

## 本节小结

- ThinkPHP原生模板，前后端一体
- Tailwind CSS通过CDN引入
- 使用View::fetch()渲染模板
- 使用View::assign()传递数据

---

## 下节预告

下一节我们将完成事件列表和详情页面。
