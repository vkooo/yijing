<?php

return array(
    'title' => '超级海报',
    "path"=> "/poster",
    'perms' => 'poster',
    "redirect"=> "/poster/product",
    "children"=> array(
        array(
            "title" => "商品海报",
            'perms' => 'poster:product',
            "path"=> "/poster/product",
            'children' => array(
                array('title' => '添加', 'perms' => 'poster:product:create', 'type' => 3),
                array('title' => '编辑', 'perms' => 'poster:product:edit', 'type' => 3),
                array('title' => '保存', 'perms' => 'poster:product:update', 'type' => 3),
                array('title' => '删除', 'perms' => 'poster:product:delete', 'type' => 3),
            ),
        ),
        array(
            "title" => "邀请海报",
            'perms' => 'poster:invitation',
            "path"=> "/poster/invitation",
            'children' => array(
                array('title' => '添加', 'perms' => 'poster:invitation:create', 'type' => 3),
                array('title' => '编辑', 'perms' => 'poster:invitation:edit', 'type' => 3),
                array('title' => '保存', 'perms' => 'poster:invitation:update', 'type' => 3),
                array('title' => '删除', 'perms' => 'poster:invitation:delete', 'type' => 3),
            ),
        )
    )
);
