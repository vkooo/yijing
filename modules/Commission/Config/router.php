<?php

return array(
    'title' => '分销中心',
    "path"=> "/commission",
    'perms' => 'commission',
    "redirect"=> "/commission/agent",
    "children"=> array(
        array(
            'perms' => 'commission:agent',
            "title" => "分销商管理",
            "path"=> "/commission/agent",
            'children' => array(
                array('title' => '编辑', 'perms' => 'commission:agent:edit', 'type' => 3),
                array('title' => '更新状态', 'perms' => 'commission:agent:update', 'type' => 3),
            ),
        ),
        array(
            'perms' => 'commission:level',
            "title" => "分销商等级",
            "path"=> "/commission/level",
            'children' => array(
                array('title' => '添加', 'perms' => 'commission:level:create', 'type' => 3),
                array('title' => '编辑', 'perms' => 'commission:level:edit', 'type' => 3),
                array('title' => '保存', 'perms' => 'commission:level:update', 'type' => 3),
                array('title' => '删除', 'perms' => 'commission:level:delete', 'type' => 3),
            ),
        ),
        array(
            'perms' => 'commission:set',
            "title" => "分销商设置",
            "path"=> "/commission/set",
        )
    )
);
