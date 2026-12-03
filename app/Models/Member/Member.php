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

namespace App\Models\Member;

use App\Events\MemberMoneyUpdated;
use App\Events\MemberRegistered;
use App\Traits\HasRecursiveParent;
use App\Traits\MysqlTable;
use App\Traits\SerializesDates;
use File;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Overtrue\Pinyin\Converter;
use Overtrue\Pinyin\Pinyin;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Member extends Authenticatable implements JWTSubject
{
    use SoftDeletes;
    use MysqlTable;
    use HasRecursiveParent;
    use SerializesDates;


    protected $table         = 'member';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $hidden = ['password'];

    protected $fillable = [
        'nickname', 'avatar', "platform", 'level_id'
        , 'code', "parent_id", 'is_realname', 'realname', "id_card", 'withdraw_face_verified_at'
        , 'mobile', "email", "account"
        , 'password', "pay_password"
        , "ali_name", "ali_account", 'birthday'
        , 'money' ,'score', "commission",
        'sex', 'province_code', 'city_code', 'area_code', 'street_code', 'address_info'
        , 'latitude', 'longitude', 'status','description','create_id'
        ,'is_agent', 'agent_level_id', 'agent_time', "subscribe", "initial", "pinyin"
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    protected function getParentKeyName(): string
    {
        return 'pid';
    }


    protected $appends = [
        'platform_text', "region_code", "region_text", "qrcode", "status_text", "subscribe_text", "is_realname_text"
    ];

    public function level(){
        return $this->hasOne(MemberLevel::class, 'id', 'level_id');
    }

    public function memberTags()
    {
        return $this->hasMany(MemberTag::class, 'member_id', 'id');
    }

    public function agent(){
        return $this->hasOne(Member::class, 'id', 'parent_id');
    }

    public function children()
    {
        // 这里定义了一个一对多的关联，表示一个用户可以有多个下级用户
        return $this->hasMany(Member::class, 'parent_id');
    }

    /**
     * 无限极
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function relationGraph()
    {
        // 这里定义了一个一对多的关联，表示一个用户可以有多个下级用户
        return $this->hasMany(Member::class, 'parent_id')
            ->select('id', 'nickname', 'avatar', 'level_id', "mobile", 'parent_id', 'created_at')
            ->with(['relationGraph', "level"=> function($query) {
                $query->select('id', 'name');
            }]);
    }

    /**
     * 获取指定级别的下级用户，并以树形结构组织
     *
     * @param int $level  要获取的级别
     * @return \Illuminate\Support\Collection
     */
    public function getDescendantsByLevel(int $level): ?\Illuminate\Support\Collection
    {
        return $this->getChildrenByLevel($level, $this, 1); // 传入 1 表示排除一级是自己的情况
    }

    protected function getChildrenByLevel($level, $parent, $currentLevel)
    {
        if ($level <= 0) {
            return null;
        }

        $children = $parent->children;
        if ($children->isEmpty() || ($currentLevel === 1 && $level === 1)) {
            return $children;
        }

        $level--;

        $result = [];

        foreach ($children as $child) {
            $child->children = $this->getChildrenByLevel($level, $child, $currentLevel + 1);
            $result[] = $child;
        }

        return collect($result);
    }

    /**
     * 根据所有下级树合并成一维数组
     *
     * @param $array
     * @return array
     */
    function flattenArray($array): array
    {
        $result = [];

        if ($array instanceof Collection) {
            $array = $array->toArray();
        }

        foreach ($array as $item) {
            // 将当前项添加到结果数组中
            $result[] = $item;

            // 如果当前项有子成员，递归调用flattenArray函数
            if (isset($item['children']) && is_array($item['children']) && count($item['children']) > 0) {
                $result = array_merge($result, $this->flattenArray($item['children']));
            }
        }

        return $result;
    }

    public function getStatusTextAttribute($value)
    {
        $arr = array(
            1=> "正常",
            2=> "禁用",
        );
        return $arr[$this->status];
    }

    public function findAncestors($id): array
    {
        $ancestors = [];
        // 查询当前节点的信息
        $node = Db::name('boss_form')->where('id', $id)->find();

        if (!empty($node)) {
            $ancestors[] = $node['id'];
            if (!empty($node['parent_id'])) {
                $result = $this->findAncestors($node['parent_id']);

                if (!empty($result)) {
                    $ancestors = array_merge($ancestors, $result);
                }
            }
        }

        return $ancestors;
    }

    public function platformArr(){
        return array(
            0 => "默认",
            1 => "公众号",
            2 => "小程序",
            3 => "APP",
        );
    }

    public function subscribeArr(){
        return array(
            0 => "未关注",
            1 => "已关注",
        );
    }

    public function is_realnameArr(){
        return array(
            0 => "未认证",
            1 => "已认证",
        );
    }

    public function getPlatformTextAttribute($value)
    {
        return $this->platformArr()[$this->platform];
    }

    public function getSubscribeTextAttribute($value)
    {
        return $this->subscribeArr()[$this->subscribe];
    }

    public function getIsRealnameTextAttribute(){
        return $this->is_realnameArr()[$this->is_realname];

    }


    public function getRegionCodeAttribute($value)
    {
        if ($this->province_code){
            return [$this->province_code, $this->city_code, $this->area_code];
        }
        return [];
    }

    public function getRegionTextAttribute($value)
    {
        $arr = [];
        if ($this->province_code)
            $arr[] = get_province($this->province_code);

        if ($this->city_code)
            $arr[] = get_city($this->city_code);

        if ($this->area_code)
            $arr[] = get_area($this->area_code);

        return implode(" ", $arr);
    }

    public function getQrcodeAttribute($value)
    {
        $dir = "member/invitation";
        $qrcode = $dir . "/{$this->id}.png";
        return asset($qrcode);
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return ['role' => 'api'];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            $code = self::makeUniqueCodeString();
            $member->code = $code;
            return $member;
        });

        static::created(function ($member) {
            $password = make_random_string(10);
            $member->raw_password = $member->password ?? $password;
            $member->password = Hash::make($member->password ?? $password);
            event(new MemberRegistered($member));
        });
        static::updating(function ($member) {
            if ($member->isDirty(['nickname'])) {
                $member->initial = strtoupper(substr(Pinyin::abbr($member->nickname)->join(''), 0, 1));
                $member->pinyin = Pinyin::sentence($member->nickname, Converter::TONE_STYLE_NONE)->join(' ');
            }
        });

    }


}
