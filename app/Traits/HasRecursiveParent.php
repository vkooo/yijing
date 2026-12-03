<?php
/*
 * // +----------------------------------------------------------------------
 * // | SgAdmin快速开发前后端分离管理后台（PHP版）
 * // +----------------------------------------------------------------------
 * // | 欢迎阅读学习系统程序代码，建议反馈是我们前进的动力
 * // | 未经许可不能去掉SgAdmin相关版权
 * // | github：https://github.com/vkooo
 * // | 访问官网：https://www.vk7.cc
 * // | SgAdmin团队 版权所有 拥有最终解释权
 * // +----------------------------------------------------------------------
 * // | Author: SgAdmin Team <author: 1013143203@qq.com>
 * // +----------------------------------------------------------------------
 */

declare(strict_types=1);

namespace App\Traits;

use App\Exceptions\GlobalException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * 无线获取上级
 */
trait HasRecursiveParent
{
    /**
     * 获取模型主键字段，默认是 id
     * 子类可重写
     */
    protected function getPrimaryKeyName(): string
    {
        return $this->getKeyName(); // 默认使用模型主键
    }


    /**
     * 获取父级字段名，默认是 pid
     * 子类可重写该方法
     */
    protected function getParentKeyName(): string
    {
        return 'pid';
    }

    /**
     * 获取父级关联模型字段，默认关联自己
     */
    public function parentNode(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(static::class, $this->getParentKeyName());
    }

    /**
     * 递归获取所有上级模型（从当前往上直到顶级）
     *
     * @param int $maxDepth 防止死循环的最大层级限制（默认100）
     * @return array
     */
    public function getAncestors(int $maxDepth = 100): array
    {
        $ancestors = [];
        $current = $this->parentNode()->first();

        $depth = 0;
        while ($current && $depth < $maxDepth) {
            $ancestors[] = $current;
            $current = $current->parentNode()->first();
            $depth++;
        }

        return $ancestors;
    }

    /**
     * 递归获取所有上级 ID（从顶级到当前）
     *
     * @return array
     */
    public function getAncestorIds(): array
    {
        $ids = [];
        $current = $this->parentNode()->first();
        $depth = 0;

        while ($current && $depth < 100) {
            array_unshift($ids, $current->{$this->getPrimaryKeyName()});
            $current = $current->parentNode()->first();
            $depth++;
        }

        return $ids;
    }

    /**
     * 获取顶级祖先模型（最上级）
     *
     * @return static|null
     */
    public function getRootAncestor(): ?self
    {
        $current = $this->parentNode()->first();
        $depth = 0;

        while ($current && $depth < 100) {
            $next = $current->parentNode()->first();
            if (!$next) {
                return $current;
            }
            $current = $next;
            $depth++;
        }

        return null;
    }
}
