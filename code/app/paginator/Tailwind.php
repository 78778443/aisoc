<?php
namespace app\paginator;

use think\Paginator;

/**
 * Tailwind CSS 分页驱动
 */
class Tailwind extends Paginator
{
    /**
     * 上一页按钮
     */
    protected function getPreviousButton(string $text = '上一页'): string
    {
        if ($this->currentPage() <= 1) {
            return '<span class="px-4 py-2 text-slate-400 bg-slate-100 rounded-lg cursor-not-allowed">' . $text . '</span>';
        }

        $url = $this->url($this->currentPage() - 1);
        return '<a href="' . htmlentities($url) . '" class="px-4 py-2 text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-blue-600 transition-colors">' . $text . '</a>';
    }

    /**
     * 下一页按钮
     */
    protected function getNextButton(string $text = '下一页'): string
    {
        if (!$this->hasMore) {
            return '<span class="px-4 py-2 text-slate-400 bg-slate-100 rounded-lg cursor-not-allowed">' . $text . '</span>';
        }

        $url = $this->url($this->currentPage() + 1);
        return '<a href="' . htmlentities($url) . '" class="px-4 py-2 text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-blue-600 transition-colors">' . $text . '</a>';
    }

    /**
     * 页码按钮
     */
    protected function getLinks(): string
    {
        if ($this->simple) {
            return '';
        }

        $block = [
            'first'  => null,
            'slider' => null,
            'last'   => null,
        ];

        $side = 2;
        $window = $side * 2;

        if ($this->lastPage < $window + 6) {
            $block['first'] = $this->getUrlRange(1, $this->lastPage);
        } elseif ($this->currentPage <= $window) {
            $block['first'] = $this->getUrlRange(1, $window + 2);
            $block['last'] = $this->getUrlRange($this->lastPage - 1, $this->lastPage);
        } elseif ($this->currentPage > ($this->lastPage - $window)) {
            $block['first'] = $this->getUrlRange(1, 2);
            $block['last'] = $this->getUrlRange($this->lastPage - ($window + 2), $this->lastPage);
        } else {
            $block['first'] = $this->getUrlRange(1, 2);
            $block['slider'] = $this->getUrlRange($this->currentPage - $side, $this->currentPage + $side);
            $block['last'] = $this->getUrlRange($this->lastPage - 1, $this->lastPage);
        }

        $html = '';

        if (is_array($block['first'])) {
            $html .= $this->getUrlLinks($block['first']);
        }

        if (is_array($block['slider'])) {
            $html .= $this->getDots();
            $html .= $this->getUrlLinks($block['slider']);
        }

        if (is_array($block['last'])) {
            $html .= $this->getDots();
            $html .= $this->getUrlLinks($block['last']);
        }

        return $html;
    }

    /**
     * 渲染分页html
     */
    public function render()
    {
        if ($this->hasPages()) {
            if ($this->simple) {
                return sprintf(
                    '<div class="flex items-center space-x-2">%s %s</div>',
                    $this->getPreviousButton(),
                    $this->getNextButton()
                );
            } else {
                return sprintf(
                    '<div class="flex items-center space-x-1">%s %s %s</div>',
                    $this->getPreviousButton(),
                    $this->getLinks(),
                    $this->getNextButton()
                );
            }
        }
        return '';
    }

    /**
     * 生成一个可点击的按钮
     */
    protected function getAvailablePageWrapper(string $url, string $page): string
    {
        return '<a href="' . htmlentities($url) . '" class="w-10 h-10 flex items-center justify-center text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-blue-600 transition-colors">' . $page . '</a>';
    }

    /**
     * 生成一个禁用的按钮
     */
    protected function getDisabledTextWrapper(string $text): string
    {
        return '<span class="w-10 h-10 flex items-center justify-center text-slate-400 bg-slate-100 rounded-lg cursor-not-allowed">' . $text . '</span>';
    }

    /**
     * 生成一个激活的按钮
     */
    protected function getActivePageWrapper(string $text): string
    {
        return '<span class="w-10 h-10 flex items-center justify-center text-white bg-blue-600 rounded-lg font-medium shadow-lg shadow-blue-500/30">' . $text . '</span>';
    }

    /**
     * 生成省略号按钮
     */
    protected function getDots(): string
    {
        return '<span class="w-10 h-10 flex items-center justify-center text-slate-400">...</span>';
    }

    /**
     * 批量生成页码按钮
     */
    protected function getUrlLinks(array $urls): string
    {
        $html = '';

        foreach ($urls as $page => $url) {
            $html .= $this->getPageLinkWrapper($url, $page);
        }

        return $html;
    }

    /**
     * 生成普通页码按钮
     */
    protected function getPageLinkWrapper(string $url, string $page): string
    {
        if ($this->currentPage() == $page) {
            return $this->getActivePageWrapper($page);
        }

        return $this->getAvailablePageWrapper($url, $page);
    }
}
