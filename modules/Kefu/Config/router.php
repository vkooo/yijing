<?php

return array(
    'title' => '客服',
    "path"=> "/kefu",
    'perms' => 'kefu',
    "children"=> array(
        array(
            "title" => "客服列表",
            'perms' => 'kefu:index',
            "path"=> "/kefu/index",
            'type' => 2,
            "children" => [
                [
                    'title' => '添加',
                    'perms' => 'kefu:create',
                    'type' => 3,
                ],
                [
                    'title' => '编辑',
                    'perms' => 'kefu:edit',
                    'type' => 3,
                ],
                [
                    'title' => '删除',
                    'perms' => 'kefu:delete',
                    'type' => 3,
                ],
                [
                    'title' => '保存',
                    'perms' => 'kefu:update',
                    'type' => 3,
                ],
            ]
        ),
        [
            'title' => '词库分类',
            'path' => '/kefu/lexicon/category',
            'perms' => 'kefu:lexicon:category',
            'type' => 2,
            "children" => [
                [
                    'title' => '添加',
                    'perms' => 'kefu:lexicon:category:create',
                    'type' => 3,
                ],
                [
                    'title' => '编辑',
                    'perms' => 'kefu:lexicon:category:edit',
                    'type' => 3,
                ],
                [
                    'title' => '删除',
                    'perms' => 'kefu:lexicon:category:delete',
                    'type' => 3,
                ],
                [
                    'title' => '保存',
                    'perms' => 'kefu:lexicon:category:update',
                    'type' => 3,
                ],
            ],
        ],
        [
            'title' => '词库列表',
            'path' => '/kefu/lexicon/index',
            'perms' => 'kefu:lexicon:index',
            'type' => 2,
            "children" => [
                [
                    'title' => '添加',
                    'perms' => 'kefu:lexicon:create',
                    'type' => 3,
                ],
                [
                    'title' => '编辑',
                    'perms' => 'kefu:lexicon:edit',
                    'type' => 3,
                ],
                [
                    'title' => '删除',
                    'perms' => 'kefu:lexicon:delete',
                    'type' => 3,
                ],
                [
                    'title' => '保存',
                    'perms' => 'kefu:lexicon:update',
                    'type' => 3,
                ],
            ],
        ],
        [
            'title' => '客服配置',
            'path' => '/system/kefu_config',
            'component' => 'system/setSystem/form',
            'perms' => 'kefu:setting',
            'type' => 2,
        ],
    )
);
