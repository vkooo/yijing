<?php

return array(
    'title' => '优惠券',
    "path"=> "/coupon",
    'perms' => 'coupon',
    "redirect"=> "/coupon/index",
    "children"=> array(
        array(
            'perms' => 'coupon:index',
            "title" => "优惠券列表",
            "path"=> "/coupon/index",
        ),
        array(
            'perms' => 'coupon:member',
            "title" => "用户领取记录",
            "path"=> "/coupon/member",
        ),
    )
);
