<?php

// @formatter:off
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models\Auth{
/**
 * App\Models\Auth\Menu
 *
 * @property int $id
 * @property string|null $name
 * @property int $pid
 * @property string|null $icon
 * @property string|null $param
 * @property string|null $path
 * @property string|null $component
 * @property string|null $redirect
 * @property int $type 1是模块 2是菜单 3是节点
 * @property string|null $perms 权限标识
 * @property int $status 1启用 2禁用
 * @property int $is_public 1公共菜单
 * @property string|null $description
 * @property int $create_id
 * @property int $update_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Auth\Role[] $role
 * @property-read int|null $role_count
 * @method static \Illuminate\Database\Eloquent\Builder|Menu newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Menu newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Menu query()
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereComponent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereCreateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereIsPublic($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereParam($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu wherePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu wherePerms($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu wherePid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereRedirect($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereUpdateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereUpdatedAt($value)
 */
	class Menu extends \Eloquent {}
}

namespace App\Models\Auth{
/**
 * App\Models\Auth\Role
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int $status 1启用 2禁用
 * @property int $create_id
 * @property int $update_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Auth\Menu[] $menu
 * @property-read int|null $menu_count
 * @method static \Illuminate\Database\Eloquent\Builder|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereCreateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereUpdateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereUpdatedAt($value)
 */
	class Role extends \Eloquent {}
}

namespace App\Models\Auth{
/**
 * App\Models\Auth\RoleMenu
 *
 * @property int $id
 * @property int $role_id
 * @property int $menu_id
 * @method static \Illuminate\Database\Eloquent\Builder|RoleMenu newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RoleMenu newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RoleMenu query()
 * @method static \Illuminate\Database\Eloquent\Builder|RoleMenu whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RoleMenu whereMenuId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RoleMenu whereRoleId($value)
 */
	class RoleMenu extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\BaseModel
 *
 * @method static \Illuminate\Database\Eloquent\Builder|BaseModel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BaseModel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BaseModel query()
 */
	class BaseModel extends \Eloquent {}
}

namespace App\Models\Common{
/**
 * App\Models\Common\Area
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Common\Street[] $street_all
 * @property-read int|null $street_all_count
 * @method static \Illuminate\Database\Eloquent\Builder|Area newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Area newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Area query()
 */
	class Area extends \Eloquent {}
}

namespace App\Models\Common{
/**
 * App\Models\Common\City
 *
 * @method static \Illuminate\Database\Eloquent\Builder|City newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|City newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|City query()
 */
	class City extends \Eloquent {}
}

namespace App\Models\Common{
/**
 * App\Models\Common\Attachment
 *
 * @property int $file_id 文件id
 * @property int $create_id 创建id
 * @property string $url 文件地址
 * @property string|null $fileType 文件类型
 * @property string|null $type 类型
 * @property string|null $name 文件名
 * @property string|null $ext 文件扩展名
 * @property string|null $md5 文件md5
 * @property int $size 文件大小
 * @property string $storage 存储方式
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Auth\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment query()
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereCreateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereExt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereFileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereFileType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereMd5($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereStorage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attachment whereUrl($value)
 */
	class Files extends \Eloquent {}
}

namespace App\Models\Common{
/**
 * App\Models\Common\Province
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Common\City[] $city_all
 * @property-read int|null $city_all_count
 * @method static \Illuminate\Database\Eloquent\Builder|Province newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Province newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Province query()
 */
	class Province extends \Eloquent {}
}

namespace App\Models\Common{
/**
 * App\Models\Common\Street
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Street newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Street newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Street query()
 */
	class Street extends \Eloquent {}
}

namespace App\Models\Log{
/**
 * App\Models\Log\UserAction
 *
 * @property int $id
 * @property string|null $title
 * @property int $user_id
 * @property string|null $user_name
 * @property string|null $ip
 * @property string|null $action 方法
 * @property string|null $method 请求方式
 * @property string|null $url url
 * @property string $timing 响应时长(秒)
 * @property string|null $params 参数
 * @property string|null $user_agent user_agent
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereParams($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereTiming($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAction whereUserName($value)
 */
	class UserAction extends \Eloquent {}
}

namespace App\Models\Member{
/**
 * App\Models\MemberEvent\MemberLevel
 *
 * @property int $id
 * @property string|null $name
 * @property int $level
 * @property int $status
 * @property int $create_id
 * @property int $update_id
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel query()
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel whereCreateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel whereUpdateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MemberLevel whereUpdatedAt($value)
 */
	class Level extends \Eloquent {}
}

namespace App\Models\Member{
/**
 * App\Models\MemberEvent\MemberEvent
 *
 * @property int $id
 * @property string|null $avatar
 * @property int $agentid
 * @property \App\Models\Member\MemberLevel|null $level
 * @property string|null $nickname
 * @property string|null $realname
 * @property string $mobile
 * @property string|null $password
 * @property string|null $credit1 积分
 * @property string|null $credit2 余额
 * @property int|null $sex 1男2女
 * @property int|null $pid 省
 * @property int|null $cid 市
 * @property int|null $aid 区(县)
 * @property int|null $sid 街道(镇)
 * @property string|null $address_info 具体地址
 * @property int $status 1正常 2冻结
 * @property string|null $deleted_at
 * @property string|null $description
 * @property int $create_id
 * @property int $update_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Member newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Member newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Member query()
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereAddressInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereAgentid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereAid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereCid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereCreateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereCredit1($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereCredit2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereNickname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member wherePid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereRealname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereSex($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereSid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereUpdateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Member whereUpdatedAt($value)
 */
	class Member extends \Eloquent {}
}

namespace App\Models\Setting{
/**
 * App\Models\Setting\Settings
 *
 * @property int $id
 * @property string $name
 * @property string|null $value
 * @property string|null $description
 * @property int $status 是否显示
 * @property int $create_id
 * @property int $update_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|Settings newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Settings newQuery()
 * @method static \Illuminate\Database\Query\Builder|Settings onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Settings query()
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereCreateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereUpdateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Settings whereValue($value)
 * @method static \Illuminate\Database\Query\Builder|Settings withTrashed()
 * @method static \Illuminate\Database\Query\Builder|Settings withoutTrashed()
 */
	class Settings extends \Eloquent {}
}

namespace App\Models\User{
/**
 * App\Models\UserEvent\UserEvent
 *
 * @property int $id
 * @property string $account
 * @property string|null $nickname 昵称
 * @property string $password
 * @property int $status 1正常 2冻结
 * @property int $create_id
 * @property int $update_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Auth\Role[] $role
 * @property-read int|null $role_count
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User query()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User whereAccount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User whereCreateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User whereNickname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User whereUpdateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\User whereUpdatedAt($value)
 */
	class User extends \Eloquent implements \Tymon\JWTAuth\Contracts\JWTSubject {}
}

namespace App\Models\User{
/**
 * App\Models\UserEvent\UserRole
 *
 * @property int $id
 * @property int $user_id
 * @property int $role_id
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\UserRole newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\UserRole newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\UserRole query()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\UserRole whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\UserRole whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Auth\UserRole whereUserId($value)
 */
	class UserRole extends \Eloquent {}
}

namespace App{
/**
 * App\UserEvent
 *
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 */
	class User extends \Eloquent {}
}

