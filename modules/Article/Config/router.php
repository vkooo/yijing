<?php

return array(
    'title' => '文章管理',
    "path"=> "/article",
    'perms' => 'article',
    "redirect"=> "/article/category",
    "children"=> array(
        array(
            "title" => "文章分类",
            'perms' => 'article:category',
            "path"=> "/article/category",
            'type' => 2,
            "children" => [
                [
                    'title' => '添加',
                    'perms' => 'article:category:create',
                    'type' => 3,
                ],
                [
                    'title' => '编辑',
                    'perms' => 'article:category:edit',
                    'type' => 3,
                ],
                [
                    'title' => '删除',
                    'perms' => 'article:category:delete',
                    'type' => 3,
                ],
                [
                    'title' => '保存',
                    'perms' => 'article:category:update',
                    'type' => 3,
                ],
            ]
        ),
        array(
            "title" => "文章列表",
            'perms' => 'article:index',
            "path"=> "/article/index",
            'type' => 2,
            "children" => [
                [
                    'title' => '添加',
                    'perms' => 'article:create',
                    'type' => 3,
                ],
                [
                    'title' => '编辑',
                    'perms' => 'article:edit',
                    'type' => 3,
                ],
                [
                    'title' => '删除',
                    'perms' => 'article:delete',
                    'type' => 3,
                ],
                [
                    'title' => '保存',
                    'perms' => 'article:update',
                    'type' => 3,
                ],
            ]
        ),
        array(
            "title" => "文章标签",
            'perms' => 'article:tags',
            "path"=> "/article/tags",
            'type' => 2,
            "children" => [
                [
                    'title' => '添加',
                    'perms' => 'article:tags:create',
                    'type' => 3,
                ],
                [
                    'title' => '编辑',
                    'perms' => 'article:tags:edit',
                    'type' => 3,
                ],
                [
                    'title' => '删除',
                    'perms' => 'article:tags:delete',
                    'type' => 3,
                ],
                [
                    'title' => '保存',
                    'perms' => 'article:tags:update',
                    'type' => 3,
                ],
            ]
        ),
    )
);
