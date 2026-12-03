<?php

return [
    "Binance"=> "币安",
    "Okx"=> "欧易",
    "Gate"=> "芝麻",
    "Bybit"=> "Bybit(内测)",

    'failed' => '操作失败，请稍后重试',
    "success"=> "操作成功",

    "card.active"=> "开卡",
    "card.not_found"=> "卡片信息不存在",


    "all"=> "全部",
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',
    'set_payment_password' => '请先设置支付密码！',

    'account_locked' => '账号已被锁定，请 :minutes 分钟后再试',
    'account_locked_excess' => '错误次数过多，账号已锁定 :minutes 分钟',
    'password_wrong' => '密码错误，您还有 :remaining 次机会',
    "account.been_disabled" => '账号已被禁用',

    "account.required" => '账号不能为空',
    "mobile.required" => '手机号不能为空',
    "mobile.unique" => '手机号已存在',
    "mobile.exists" => '手机号不存在',
    "email.required" => '邮箱不能为空',
    "email.unique" => '邮箱已存在',
    "email.exists" => '邮箱不存在',
    'password.required' => '密码不能为空',
    'code.required' => '验证码不能为空',
    'email_code.required' => '验证码不能为空',
    'realname.required' => '姓名不能为空',
    'idcard.required' => '身份证不能为空',
    'auth.failed' => '账号或密码有误!',

    'email.invalid' => '邮箱格式有误',
    'mobile.invalid' => '手机号码格式有误',

    'mobile.same_as_old' => '更换的手机号不能与原手机号一致',
    'mobile.already_bound' => '此手机号已绑定，请更换手机号',

    'realname.email.exist' => '邮箱已存在，请更换邮箱',
    'realname.mobile.exist' => '手机已存在，请更换手机号',

    'realname.verified' => '已经实名认证，请勿重复认证',
    'realname.pending' => '正在审核中，请勿重复认证',
    'realname.failed' => '实名认证失败',




    'operation.too_frequent' => '验证操作频繁，请 :minutes 分钟后再试',
    'captcha.too_frequent' => '请勿频繁获取验证码，稍后再试',
    'mobile.send_limit_reached' => '此手机号今日发送次数已用尽',
    'ip.send_limit_reached' => '此IP今日发送次数已用尽',
    'captcha.expired' => '验证码已失效，请重新获取',
    'captcha.locked' => '验证码输错已达上限，:minutes 分钟内无法再验证',
    'verification.failed_attempts' => '验证失败，您还有 :remaining 次尝试机会',
    'email.send_limit_reached' => '此邮箱今日发送次数已用尽',

    'user.not_found' => '用户信息不存在',


    'user.balance_not_enough' => '当前余额不足 :amount U',
    'user.not_verified' => '用户未实名，请先实名',
    'card.applying' => '已有订单正在审核中，请耐心等待',
    "card.no_card_go_apply"=> "暂无卡片，前往申请",

    'level_id.required' => '等级不能为空',
    'level_id.exists' => '等级不存在',
    'upgrade_level.already_level' => '您已是:level_name，无需重复升级',


    'wallet.insufficient_money' => '您的账户余额不足，最多可兑换 :money 元',
    'wallet.in_progress' => '正在执行请求，请稍后再试',

    "withdraw.to_cad_min_error" => "最低提现金额为:amount U",
    "withdraw.to_cad_max_error" => "单笔最高提现:amount U，请分多次操作",


    'yubibao.min_limit' => '起购金额为 :min_purchase',
    'yubibao.max_limit' => '上限金额为 :max_purchase',
    "yubibao.free_quota"=> "当前免费额度为 :free",

    "order.not_found"=> "订单不存在",
    "order.no_withdraw_current"=> "活期产品不可转出",
    "order.no_withdraw_completed"=> "订单已完成不可转出",
    "order.redeem_after"=> ":time 后才可赎回",


    "no_merch_default_user_id"=> "请先绑定默认密钥",
    "merch.max_limit"=> "最多可添加 :count个密钥",
    "merch.please.purchase"=> "请先购买跟单服务",
    "merch.please.renew"=> "跟单服务已过期，请续费",
    "kefu.empty_tips"=> "正在接入中，请稍等",



    'yubibao.order.type' => [
        1  => "活期",
        2  => "定期",
    ],

    'yubibao.order.status' => [
        1  => "已支付",
        2  => "进行中",
        3  => "已完成",
    ],

    'card.name.speedpay' => "万事达",
    'card.name.visa' => "Visa",
    'card.name.visa_virtual' => "Visa虚拟卡",

    'countrys' => [
        "CN"=> "中国 内地",
        "HK"=> "中国 香港",
        "TW"=> "中国 台湾",
        "US"=> "美国",
        "GB"=> "英国",
        "PH"=> "菲律宾",
        "SG"=> "新加坡",
        "MY"=> "马来西亚",
        "JP"=> "日本",
        "KR"=> "韩国",
        "RU"=> "俄罗斯",
        "ID"=> "印尼",
    ],

    'money.log.action' => [
        1  => "实时兑换",
        2  => "系统转入",
        3  => "申请万事达卡",
        4  => "KYC万事达审核驳回",
        5  => "KYC内部审核驳回",
        6  => "申请提现到链",
        7  => "充值记录",
        8  => "提现到链驳回",
        9  => "系统扣除",
        10 => "升级会员",
        11 => "申请提现到卡",
        12 => "提现到卡驳回",
        13 => "佣金转入",
        14 => "转入到余币宝",
        15 => "余币宝提现",
        16 => "购买跟单",
        17 => "BSC充值",
        18 => "TRON充值",
        19 => "ETH充值",
        20  => "申请Visa卡",
        21  => "Visa审核驳回",
        22  => "Visa内部审核驳回",
        23  => "申请Visa虚拟卡",
        24  => "Visa虚拟卡审核驳回",
        25  => "Visa虚拟卡内部审核驳回",
    ],

    "commission.log.reward_type" => [
        1 => "开卡返佣",
        2 => "合伙人返佣",
        3 => "屯卡佣金",
        4 => "流水级差佣金",
        5 => "流水同级佣金",
        6 => "系统转入",
        7 => "划转到钱包",
        8 => "系统扣除",
    ],

    "withdraw.log.status" => [
        1=> "审核中",
        2=> "已打款",
        3=> "已驳回",
    ],

    "withdraw.log.method" => [
        1=> "链上提币",
        2=> "银行卡",
        3=> "支付宝",
    ],

    "exchange.log.status" => [
        1 => "审核中",
        2 => "已完成",
        3 => "失败",
    ],

    "realname.status" => [
        1=> "待审核",
        2=> "已审核",
        3=> "驳回",
    ]

];
