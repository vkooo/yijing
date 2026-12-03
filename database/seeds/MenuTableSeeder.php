<?php

use App\Models\Auth\Menu;
use Illuminate\Database\Seeder;

class MenuTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('menu')->truncate();
        $menu = [
            [
                'title' => '权限',
                'icon' => 'lock',
                'path' => '/auth',
                'component' => '#',
                'type' => 1,

                "children" => [
                    [
                        'title' => '账号管理',
                        'path' => '/auth/user',
                        'perms' => 'user',
                        'component' => 'user/index',
                        'type' => 2,

                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'user:create',
                                'type' => 3,

                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'user:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '保存',
                                'perms' => 'user:update',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'user:delete',
                                'type' => 3,

                            ]
                        ]
                    ],
                    [
                        'title' => '角色管理',
                        'path' => '/auth/role',
                        'perms' => 'role',
                        'component' => 'role/index',
                        'type' => 2,

                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'role:create',
                                'type' => 3,

                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'role:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '分配权限',
                                'perms' => 'role:perms',
                                'type' => 3,

                            ],
                            [
                                'title' => '保存',
                                'perms' => 'role:update',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'role:delete',
                                'type' => 3,

                            ],
                            [
                                'title' => '应用权限',
                                'perms' => 'role:addons',
                                'type' => 3,

                            ]
                        ]
                    ],
                    [
                        'title' => '菜单管理',
                        'path' => '/auth/menu',
                        'perms' => 'menu',
                        'component' => 'menu/index',
                        'type' => 2,

                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'menu:create',
                                'type' => 3,

                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'menu:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '保存',
                                'perms' => 'menu:update',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'menu:delete',
                                'type' => 3,

                            ],
                            [
                                'title' => '展开/折叠',
                                'perms' => 'menu:expand',
                                'type' => 3,

                            ],
                        ]
                    ],
                    [
                        'title' => '行为日志',
                        'path' => '/log/userAction',
                        'perms' => 'log:userAction',
                        'component' => 'log/userAction',
                        'type' => 2,
                    ],
                    [
                        'title' => '缓存清除',
                        'path' => '/system/clear_cache',
                        'perms' => 'system:clear_cache',
                        'component' => 'system/clear_cache',
                        'type' => 2,
                    ],
                ],
            ],

            [
                'title' => '商品',
                'icon' => 'shopping',
                'path' => '/product',
                'component' => '#',
                'type' => 1,
                "children" => [
                    [
                        'title' => '商品列表',
                        'path' => '/product/index',
                        'perms' => 'product',
                        'component' => 'product/index',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'product:create',
                                'type' => 3,
                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'product:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'product:delete',
                                'type' => 3,

                            ],
                            [
                                'title' => '保存',
                                'perms' => 'product:update',
                                'type' => 3,
                            ],
                        ]
                    ],
                    [
                        'title' => '商品分类',
                        'path' => '/product/category',
                        'perms' => 'product:category',
                        'component' => 'product/category',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '编辑',
                                'perms' => 'product:category:edit',
                                'type' => 3,
                            ],
                            [
                                'title' => '保存',
                                'perms' => 'product:category:update',
                                'type' => 3,
                            ],
                            [
                                'title' => '删除',
                                'perms' => 'product:category:delete',
                                'type' => 3,
                            ],
                        ]
                    ],
                    [
                        'title' => '评价管理',
                        'path' => '/product/reply',
                        'perms' => 'product:reply',
                        'component' => 'product/reply',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '编辑',
                                'perms' => 'product:reply:edit',
                                'type' => 3,
                            ],
                            [
                                'title' => '删除',
                                'perms' => 'product:reply:delete',
                                'type' => 3,
                            ],
                        ]
                    ],
                    [
                        'title' => '商品服务',
                        'path' => '/product/guarantee',
                        'perms' => 'product:guarantee',
                        'component' => 'product/guarantee',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'product:guarantee:create',
                                'type' => 3,
                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'product:guarantee:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'product:guarantee:delete',
                                'type' => 3,
                            ],
                            [
                                'title' => '保存',
                                'perms' => 'product::guarantee:update',
                                'type' => 3,
                            ],
                        ]
                    ],
                    [
                        'title' => '商品分组',
                        'path' => '/product/group',
                        'perms' => 'product:group',
                        'component' => 'product/group',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'product:group:create',
                                'type' => 3,
                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'product:group:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'product:group:delete',
                                'type' => 3,
                            ],
                            [
                                'title' => '保存',
                                'perms' => 'product:group:update',
                                'type' => 3,
                            ],
                        ]
                    ],
                    [
                        'title' => '价格说明',
                        'path' => '/product/description',
                        'perms' => 'product:description',
                        'component' => 'product/description',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'product:description:create',
                                'type' => 3,
                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'product:description:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'product:description:delete',
                                'type' => 3,
                            ],
                            [
                                'title' => '保存',
                                'perms' => 'product:description:update',
                                'type' => 3,
                            ],
                        ]
                    ],
                    [
                        'title' => '商城设置',
                        'path' => '/product/setting',
                        'perms' => 'product:setting',
                        'component' => 'product/setting',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '保存',
                                'perms' => 'product:setting',
                                'type' => 3,
                            ],
                        ]
                    ]
                ]
            ],

            [
                'title' => '用户',
                'icon' => 'user',
                'path' => '/member',
                'component' => '#',
                'type' => 1,
                "children" => [
                    [
                        'title' => '用户列表',
                        'path' => '/member/index',
                        'perms' => 'member',
                        'component' => 'member/index',
                        'type' => 2,

                        "children" => [
                            [
                                'title' => '新增',
                                'perms' => 'member:create',
                                'type' => 3,
                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'member:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '保存',
                                'perms' => 'member:update',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'member:delete',
                                'type' => 3,

                            ],
                        ]
                    ],
                    [
                        'title' => '用户等级',
                        'path' => '/member/level',
                        'perms' => 'member:level',
                        'component' => 'member/level',
                        'type' => 2,

                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'member:level:create',
                                'type' => 3,

                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'member:level:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'member:level:delete',
                                'type' => 3,

                            ],
                            [
                                'title' => '保存',
                                'perms' => 'member:level:update',
                                'type' => 3,

                            ],
                        ]
                    ],
                    [
                        'title' => '银行卡',
                        'path' => '/member/bankcard',
                        'perms' => 'member:bankcard',
                        'component' => 'member/bankcard',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'member:bankcard:create',
                                'type' => 3,
                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'member:bankcard:edit',
                                'type' => 3,
                            ],
                            [
                                'title' => '删除',
                                'perms' => 'member:bankcard:delete',
                                'type' => 3,
                            ],
                            [
                                'title' => '保存',
                                'perms' => 'member:bankcard:update',
                                'type' => 3,
                            ],
                        ]
                    ],
                    [
                        'title' => '实名认证',
                        'path' => '/member/realname',
                        'perms' => 'member:realname',
                        'component' => 'member/realname',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'member:realname:create',
                                'type' => 3,
                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'member:realname:edit',
                                'type' => 3,
                            ],
                            [
                                'title' => '删除',
                                'perms' => 'member:realname:delete',
                                'type' => 3,
                            ],
                            [
                                'title' => '保存',
                                'perms' => 'member:realname:update',
                                'type' => 3,
                            ],
                        ]
                    ],
                    [
                        'title' => '登录日志',
                        'path' => '/member/logins',
                        'perms' => 'member:logins',
                        'component' => 'member/logins',
                        'type' => 2,
                    ],
                    [
                        'title' => '用户配置',
                        'path' => '/system/member_config',
                        'perms' => 'member:config',
                        'component' => 'system/setSystem/form',
                        'type' => 2,
                    ],
                ]
            ],
            [
                'title' => '财务',
                'icon' => 'wallet',
                'path' => '/finance',
                'component' => '#',
                'type' => 1,
                "children" => [
                    [
                        'title' => '提现管理',
                        'perms' => 'finance:withdraw',
                        'type' => 2,
                        'path' => '/finance/withdraw',
                        "children" => [
                            [
                                'title' => '提现规则',
                                'perms' => 'finance:withdraw:rule',
                                'type' => 2,
                                'path' => '/finance/withdraw/rule',
                                'component' => 'finance/withdraw/rule',
                                "children" => [
                                    [
                                        'title' => '添加',
                                        'perms' => 'finance:withdraw:rule:create',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '编辑',
                                        'perms' => 'finance:withdraw:rule:edit',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '删除',
                                        'perms' => 'finance:withdraw:rule:delete',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '保存',
                                        'perms' => 'finance:withdraw:rule:update',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '导出',
                                        'perms' => 'finance:withdraw:rule:export',
                                        'type' => 3,
                                    ],
                                ]
                            ],
                            [
                                'title' => '提现记录',
                                'perms' => 'finance:withdraw:record',
                                'type' => 2,
                                'path' => '/finance/withdraw/record',
                                'component' => 'finance/withdraw/record',
                                "children" => [
                                    [
                                        'title' => '审核',
                                        'perms' => 'finance:withdraw:rule:update',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '导出',
                                        'perms' => 'finance:withdraw:rule:export',
                                        'type' => 3,
                                    ],
                                ]
                            ]
                        ],
                    ],
                    [
                        'title' => '充值管理',
                        'type' => 2,
                        'path' => '/finance/charge',
                        "children" => [
                            [
                                'title' => '充值规则',
                                'perms' => 'finance:charge:rule',
                                'type' => 2,
                                'path' => '/finance/charge/rule',
                                'component' => 'finance/charge/rule',
                                "children" => [
                                    [
                                        'title' => '添加',
                                        'perms' => 'finance:charge:rule:create',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '编辑',
                                        'perms' => 'finance:charge:rule:edit',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '删除',
                                        'perms' => 'finance:charge:rule:delete',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '保存',
                                        'perms' => 'finance:charge:rule:update',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '导出',
                                        'perms' => 'finance:charge:rule:export',
                                        'type' => 3,
                                    ],
                                ]
                            ],
                            [
                                'title' => '充值记录',
                                'perms' => 'finance:charge:record',
                                'type' => 2,
                                'path' => '/finance/charge/record',
                                'component' => 'finance/charge/record',
                            ]
                        ],
                    ],
                    [
                        'title' => '银行卡管理',
                        'path' => '/finance/bankcard',
                        'perms' => 'finance:bankcard',
                        'component' => 'finance/bankcard',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'finance:bankcard:create',
                                'type' => 3,

                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'finance:bankcard:edit',
                                'type' => 3,

                            ],
                            [
                                'title' => '删除',
                                'perms' => 'finance:bankcard:delete',
                                'type' => 3,
                            ],
                            [
                                'title' => '保存',
                                'perms' => 'finance:bankcard:update',
                                'type' => 3,
                            ],
                        ]
                    ],
                    [
                        'title' => '佣金记录',
                        'path' => '/finance/commissionLog',
                        'perms' => 'finance:commissionLog',
                        'component' => 'finance/commissionLog',
                        'type' => 2,
                    ],
                    [
                        'title' => '余额记录',
                        'path' => '/finance/moneyLog',
                        'perms' => 'finance:moneyLog',
                        'component' => 'finance/moneyLog',
                        'type' => 2,
                    ],
                    [
                        'title' => '积分记录',
                        'path' => '/finance/scoreLog',
                        'perms' => 'finance:scoreLog',
                        'component' => 'finance/scoreLog',
                        'type' => 2,
                    ],
                    [
                        'title' => '支付配置',
                        'path' => '/finance/payment/channel',
                        'perms' => 'finance:payment',
                        'component' => 'finance/payment/channel',
                        'type' => 2,
                        'children' => [
                            ['title' => '新增', 'perms' => 'finance:payment:create', 'type' => 3],
                            ['title' => '编辑', 'perms' => 'finance:payment:edit', 'type' => 3],
                            ['title' => '保存', 'perms' => 'finance:payment:update', 'type' => 3],
                            ['title' => '删除', 'perms' => 'finance:payment:delete', 'type' => 3],
                        ],
                    ],
                    [
                        'title' => '财务配置',
                        'path' => '/system/finance_config',
                        'perms' => 'setting:finance',
                        'component' => 'system/setSystem/form',
                        'type' => 2,
                    ],
                ]
            ],
            [
                'title' => '设计',
                'icon' => 'form',
                'path' => '/diy',
                'component' => '#',
                'type' => 1,
                "children" => [
                    [
                        'title' => '页面设计',
                        'perms' => 'diy:page',
                        'type' => 2,
                        'path' => '/diy/page',
                        'component' => 'diy/page',
                        "children" => [
                            [
                                'title' => '添加',
                                'perms' => 'diy:page:create',
                                'type' => 3,
                            ],
                            [
                                'title' => '编辑',
                                'perms' => 'diy:page:edit',
                                'type' => 3,
                            ],
                            [
                                'title' => '删除',
                                'perms' => 'diy:page:delete',
                                'type' => 3,
                            ],
                            [
                                'title' => '保存',
                                'perms' => 'diy:page:update',
                                'type' => 3,
                            ],
                        ],
                    ],
                    [
                        'title' => '底部导航',
                        'type' => 2,
                        'path' => '/diy/tabbar',
                        'perms' => 'diy:tabbar',
                        'component' => 'diy/tabbar',
                        "children" => [
                            [
                                'title' => '保存',
                                'perms' => 'diy:tabbar:update',
                                'type' => 3,
                            ],
                        ],
                    ],
                    [
                        'title' => '页面链接',
                        'path' => '/diy/url',
                        'perms' => 'diy:url',
                        'component' => 'diy/url',
                        'type' => 2,
                    ],
                ]
            ],
            [
                'title' => '插件',
                "icon"=> "component",
                'path' => '/addons',
                'component' => '#',
                'type' => 1,
                'perms' => 'addons',
            ],
            [
                'title' => '应用',
                "icon"=> "table",
                'path' => '/app',
                'component' => '#',
                'type' => 1,
                'perms' => 'app',
                "children" => [
                    [
                        'title' => '公众号',
                        'path' => '/app/wechat/official',
                        'perms' => 'app:wechat:official',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '基本配置',
                                'perms' => 'app:wechat:official:basic',
                                'type' => 2,
                                'path' => '/app/wechat/official/basic',
                                'component' => 'app/wechat/official/basic',
                            ],
                            [
                                'title' => '自动回复',
                                'perms' => 'app:wechat:official:reply',
                                'type' => 2,
                                'path' => '/app/wechat/official/reply',
                                "children" => [
                                    [
                                        'title' => '关注回复',
                                        'perms' => 'app:wechat:official:reply:subscribe',
                                        'type' => 2,
                                        'path' => '/app/wechat/official/reply/subscribe',
                                        'component' => 'app/wechat/official/reply/subscribe',
                                    ],
                                    [
                                        'title' => '关键字回复',
                                        'perms' => 'app:wechat:official:reply:keyword',
                                        'type' => 2,
                                        'path' => '/app/wechat/official/reply/keyword',
                                        'component' => 'app/wechat/official/reply/keyword',
                                        "children" => [
                                            [
                                                'title' => '添加',
                                                'perms' => 'app:wechat:official:reply:keyword:create',
                                                'type' => 3,
                                            ],
                                            [
                                                'title' => '编辑',
                                                'perms' => 'app:wechat:official:reply:keyword:edit',
                                                'type' => 3,
                                            ],
                                            [
                                                'title' => '删除',
                                                'perms' => 'app:wechat:official:reply:keyword:delete',
                                                'type' => 3,
                                            ],
                                            [
                                                'title' => '保存',
                                                'perms' => 'app:wechat:official:reply:keyword:update',
                                                'type' => 3,
                                            ],
                                        ]
                                    ],
                                ],
                            ],
                            [
                                'title' => '素材管理',
                                'perms' => 'app:wechat:official:media',
                                'type' => 2,
                                'path' => '/app/wechat/official/media',
                                'component' => 'app/wechat/official/media/index',
                                "children" => [
                                    [
                                        'title' => '上传',
                                        'perms' => 'app:wechat:official:media:upload',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '删除',
                                        'perms' => 'app:wechat:official:media:delete',
                                        'type' => 3,
                                    ],
                                ]
                            ],
                            [
                                'title' => '草稿箱',
                                'perms' => 'app:wechat:official:draft',
                                'type' => 2,
                                'path' => '/app/wechat/official/draft',
                                'component' => 'app/wechat/official/draft/index',
                                "children" => [
                                    [
                                        'title' => '添加',
                                        'perms' => 'app:wechat:official:draft:create',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '编辑',
                                        'perms' => 'app:wechat:official:draft:edit',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '删除',
                                        'perms' => 'app:wechat:official:draft:delete',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '保存',
                                        'perms' => 'app:wechat:official:draft:update',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '发布',
                                        'perms' => 'app:wechat:official:draft:freepublish',
                                        'type' => 3,
                                    ],
                                ]
                            ],
                            [
                                'title' => '发布记录',
                                'perms' => 'app:wechat:official:freepublish',
                                'type' => 2,
                                'path' => '/app/wechat/official/freepublish',
                                'component' => 'app/wechat/official/freepublish/index',
                                "children" => [
                                    [
                                        'title' => '删除',
                                        'perms' => 'app:wechat:official:freepublish:delete',
                                        'type' => 3,
                                    ],
                                ]
                            ],
                            [
                                'title' => '模版消息',
                                'perms' => 'app:wechat:official:template',
                                'type' => 2,
                                'path' => '/app/wechat/official/template',
                                'component' => 'app/wechat/official/template/index',
                            ],

                        ],
                    ],
                    [
                        'title' => '小程序',
                        'path' => '/app/wechat/mini',
                        'perms' => 'app:wechat:mini',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '基本配置',
                                'perms' => 'app:wechat:mini:basic',
                                'type' => 2,
                                'path' => '/app/wechat/mini/basic',
                                'component' => 'app/wechat/mini/basic',
                            ],
//                                    [
//                                        'title' => '小程序订阅消息',
//                                        'perms' => 'app:wechat:mini:menus',
//                                        'type' => 2,
//                                        'path' => 'menus',
//                                        'component' => 'app/wechat/mini/index',
//                                    ],
                        ]
                    ],
                    [
                        'title' => 'APP',
                        'path' => '/app/app',
                        'perms' => 'app:app',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '基本配置',
                                'perms' => 'app:app:basic',
                                'type' => 2,
                                'path' => '/app/app/basic',
                                'component' => 'app/app/basic',
                            ],
                            [
                                'title' => '版本管理',
                                'perms' => 'app:app:version',
                                'type' => 2,
                                'path' => '/app/app/version',
                                'component' => 'app/app/version',
                            ],
                        ]
                    ],
                ],
            ],
            [
                'title' => '设置',
                'icon' => 'system',
                'path' => '/system',
                'component' => '#',
                'type' => 1,
                "children" => [
                    [
                        'title' => '系统设置',
                        'path' => '/system/system_config',
                        'perms' => 'setting',
                        'component' => 'system/setSystem/form',
                        'type' => 2,

                    ],
                    [
                        'title' => '附件配置',
                        'path' => '/system/attachment_config',
                        'perms' => 'setting:attachment',
                        'component' => 'system/setSystem/form',
                        'type' => 2,
                    ],
                    [
                        'title' => '短信配置',
                        'path' => '/system/sms',
                        'perms' => 'setting:sms',
                        'component' => 'system/sms/index',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '阿里云短信',
                                'perms' => 'setting:sms:aliyun',
                                'type' => 3,
                            ],
                            [
                                'title' => '腾讯云短信',
                                'perms' => 'setting:sms:tencent',
                                'type' => 3,
                            ],
                            [
                                'title' => '飞鸽短信',
                                'perms' => 'setting:sms:feige',
                                'type' => 3,
                            ],
                        ],
                    ],
                    [
                        'title' => '邮箱配置',
                        'path' => '/system/mail_config',
                        'perms' => 'setting:mail',
                        'component' => 'system/setSystem/form',
                        'type' => 2,
                    ],
                    [
                        'title' => '协议配置',
                        'path' => '/system/agreement_config',
                        'perms' => 'setting:agreement',
                        'component' => 'system/setSystem/form',
                        'type' => 2,
                    ],
                    [
                        'title' => '配置管理',
                        'path' => '/system/sys_config',
                        'perms' => 'system:sys_config',
                        'component' => 'safe/sys_config',
                        'type' => 2,
                        "children" => [
                            [
                                'title' => '配置管理分类',
                                'perms' => 'system:sys_config:category',
                                'type' => 2,
                                'path' => '/system/sys_config/category',
                                'component' => 'system/sys_config/category',
                                "children" => [
                                    [
                                        'title' => '添加',
                                        'perms' => 'system:sys_config:category:create',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '编辑',
                                        'perms' => 'system:sys_config:category:edit',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '删除',
                                        'perms' => 'system:sys_config:category:delete',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '保存',
                                        'perms' => 'system:sys_config:category:update',
                                        'type' => 3,
                                    ],
                                ],
                            ],
                            [
                                'title' => '配置管理',
                                'perms' => 'system:sys_config:index',
                                'type' => 2,
                                'path' => '/system/sys_config/index',
                                'component' => 'system/sys_config/index',
                                "children" => [
                                    [
                                        'title' => '添加',
                                        'perms' => 'system:sys_config:create',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '编辑',
                                        'perms' => 'system:sys_config:edit',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '删除',
                                        'perms' => 'system:sys_config:delete',
                                        'type' => 3,
                                    ],
                                    [
                                        'title' => '保存',
                                        'perms' => 'system:sys_config:update',
                                        'type' => 3,
                                    ],
                                ],
                            ],
                        ]
                    ],
                ]
            ],
        ];

        $menu = $this->recursion($menu);

        foreach ($menu as $m) {
            Menu::create($m);
        }
        dump('菜单添加 success');
        // 角色权限
//        for ($i = 0; $i < count($menu); $i++) {
//            $role_menu[] = ['menu_id' => $menu[$i]['id'], 'role_id' => 1];
//        }
//        \DB::table('role_menu')->insert($role_menu);

        dump('角色权限添加 success');
    }

    protected function recursion($menu, $pid = 0)
    {
        global $res;
        foreach ($menu as &$m) {
            global $id;
            if (!$m['id']) {
                $m['id'] = ++$id;
            }
            if ($pid) {
                $m['pid'] = $pid;
            }
            if (is_array($m['children'])) {
                $m['children'] = $this->recursion($m['children'], $id);
                unset($m['children']);
            }
            $m["component"] = trim($m["component"], "/");
            $res[] = $m;
        }
        return $res;
    }
}
