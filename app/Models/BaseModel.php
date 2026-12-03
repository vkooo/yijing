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

namespace App\Models;

use App\Exceptions\GlobalException;
use App\Traits\HasRecursiveParent;
use App\Traits\MysqlTable;
use App\Traits\SerializesDates;
use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class BaseModel extends Model
{
    use MysqlTable;
    use HasRecursiveParent;
    use SerializesDates;

    protected function getStatusTextAttribute($value)
    {
        $arr = array(
            1=> "启用",
            2=> "禁用",
        );
        return $arr[$this->status];
    }

    protected function jsonToArr($value)
    {
        $decodedValue = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decodedValue;
        } else {
            // 处理 JSON 解析错误
            return $value;
        }
    }

    /**
     * 字符串以逗号转为数组
     * @param $value
     * @return array
     */
    public function stringToIntvalToJArr($value)
    {
        if ($value){
            return array_map('intval', explode(",", $value));
        }
        return [];
    }
}
