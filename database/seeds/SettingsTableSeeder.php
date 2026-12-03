<?php

use App\Models\Setting\Settings;
use App\Models\Setting\SysConfig;
use App\Models\Setting\SysConfigCategory;
use Illuminate\Database\Seeder;

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sys_config_category')->truncate();
        DB::table('sys_config')->truncate();
        $categorys = [
            [
                'name' => '系统配置',
                'key'  => 'system_config',
                'children' => [
                    [
                        'name' => '地图配置',
                        'key'  => 'system_config_map',
                        'sort' => 90,
                        'config' => [
                            ['name' => '地图服务商', 'key' => 'system_config_map_provider', 'type' => 4, 'required' => 1, 'value' => 'tencent', 'sort' => 100, 'desc' => '后台地图选址所使用的地图服务', 'options' => 'tencent:腾讯地图'.PHP_EOL.'amap:高德地图'],
                            ['name' => '腾讯地图 Key', 'key' => 'system_config_map_tencent_key', 'type' => 1, 'required' => 0, 'value' => '', 'sort' => 90, 'desc' => '选择腾讯地图时使用，请填写腾讯位置服务 Key', 'options' => ''],
                            ['name' => '腾讯地图 Referer', 'key' => 'system_config_map_referer', 'type' => 1, 'required' => 0, 'value' => 'vk_referer', 'sort' => 80, 'desc' => '仅腾讯地图选点组件使用，固定填写 vk_referer，无需在控制台单独配置', 'options' => ''],
                            ['name' => '高德地图 Key', 'key' => 'system_config_map_amap_key', 'type' => 1, 'required' => 0, 'value' => '', 'sort' => 70, 'desc' => '选择高德地图时使用，请填写 Web 端（JS API）Key', 'options' => ''],
                            ['name' => '高德安全密钥', 'key' => 'system_config_map_security_code', 'type' => 10, 'required' => 0, 'value' => '', 'sort' => 60, 'desc' => '仅高德 JS API 2.0 使用：安全密钥（securityJsCode）', 'options' => ''],
                        ],
                    ],
                    [
                        'name' => '基础配置',
                        'key'  => 'system_config_basic',
                        'sort' => 100,
                        'config' => [
                            ['name' => '网站名称', 'key' => 'system_config_basic_name', 'type' => 1, 'required' => 1, 'value' => 'VK系统', 'desc' => '网站及管理后台显示的名称', 'options' => ''],
                            ['name' => '站点域名', 'key' => 'system_config_basic_appurl', 'type' => 1, 'required' => 1, 'value' => 'https://vk.vk4.cn', 'desc' => '格式：http(s)://域名(:端口)，请勿随意更改', 'options' => ''],
                            ['name' => '禁止访问IP', 'key' => 'system_config_basic_forbidden_ip', 'type' => 3, 'required' => 0, 'value' => '', 'desc' => '多个 IP 使用英文逗号分隔', 'options' => ''],
                            ['name' => '备案号', 'key' => 'system_config_basic_beian', 'type' => 1, 'required' => 0, 'value' => '', 'desc' => '网站备案编号', 'options' => ''],
                            ['name' => '网站LOGO', 'key' => 'system_config_basic_logo', 'type' => 6, 'required' => 0, 'value' => '', 'desc' => '管理端及桌面端使用的 Logo', 'options' => ''],
                            ['name' => '移动端LOGO', 'key' => 'system_config_basic_wap_logo', 'type' => 6, 'required' => 0, 'value' => '', 'desc' => '移动端使用的 Logo', 'options' => ''],
                            ['name' => '站点状态', 'key' => 'system_config_basic_close', 'type' => 4, 'required' => 1, 'value' => 1, 'desc' => '控制网站是否关闭', 'options' => '1:正常'.PHP_EOL.'2:关闭'],
                        ],
                    ],

                ],
            ],
            [
                'name' => '用户配置',
                "key"  => "member_config",
                "children" => [
                    [
                        'name' => '注册配置',
                        'key' => 'member_config_register',
                        'config' => [
                            [
                                "name" => "是否反佣",
                                "key" => "member_config_register_enable",
                                "type" => 4,
                                "required" => 0,
                                "value" => 1,
                                "desc" => "是否开启拉新反佣",
                                "options" => "1:开启" . PHP_EOL . "2:关闭",
                            ],
                            [
                                "name" => "反佣锚点",
                                "key" => "member_config_register_anchor",
                                "type" => 4,
                                "required" => 0,
                                "value" => 1,
                                "desc" => "是否开启拉新反佣",
                                "options" => "1:开启" . PHP_EOL . "2:关闭",
                            ],
                            [
                                "name" => "拉新反佣",
                                "key" => "member_config_register_commission",
                                "type" => 1,
                                "required" => 0,
                                "value" => "",
                                "desc" => "拉新奖励金额",
                                "options" => "",
                            ],
                            [
                                "name" => "拉新反积分",
                                "key" => "member_config_register_score",
                                "type" => 1,
                                "required" => 0,
                                "value" => "",
                                "desc" => "拉新奖励积分",
                                "options" => "",
                            ],
                        ]
                    ],
                    [
                        'name' => '三要素认证',
                        'key' => 'member_config_auth_realname',
                        'config' => [
                            [
                                "name" => "阿里云AccessKey ID",
                                "key" => "realname_three_factor_access_key_id",
                                "type" => 1,
                                "required" => 1,
                                "value" => "",
                                "desc" => "阿里云手机号三要素认证服务 AccessKey ID",
                                "options" => "",
                            ],
                            [
                                "name" => "阿里云AccessKey Secret",
                                "key" => "realname_three_factor_secret_key",
                                "type" => 10,
                                "required" => 1,
                                "value" => "",
                                "desc" => "阿里云手机号三要素认证服务 AccessKey Secret，请妥善保管",
                                "options" => "",
                            ],
                            [
                                "name" => "实名三要素认证",
                                "key" => "realname_three_factor_enable",
                                "type" => 4,
                                "required" => 0,
                                "value" => 1,
                                "desc" => "关闭后实名资料进入人工审核",
                                "options" => "1:开启" . PHP_EOL . "2:关闭",
                            ],
                            [
                                "name" => "三要素Endpoint",
                                "key" => "realname_three_factor_endpoint",
                                "type" => 1,
                                "required" => 0,
                                "value" => "cloudauth.aliyuncs.com",
                                "desc" => "阿里云官方手机号三要素核验服务地址",
                                "options" => "",
                            ],
                            [
                                "name" => "实名三要素超时",
                                "key" => "realname_three_factor_timeout",
                                "type" => 2,
                                "required" => 0,
                                "value" => 5,
                                "desc" => "请求超时时间，单位秒",
                                "options" => "",
                            ],
                        ],
                    ],
                    [
                        'name' => '人脸认证',
                        'key' => 'member_config_auth_face',
                        'config' => [
                            [
                                "name" => "阿里云AccessKey ID",
                                "key" => "member_config_auth_face_access_key_id",
                                "type" => 1,
                                "required" => 1,
                                "value" => "",
                                "desc" => "阿里云金融级实人认证 AccessKey ID",
                                "options" => "",
                            ],
                            [
                                "name" => "阿里云AccessKey Secret",
                                "key" => "member_config_auth_face_secret_key",
                                "type" => 10,
                                "required" => 1,
                                "value" => "",
                                "desc" => "阿里云金融级实人认证 AccessKey Secret，请妥善保管",
                                "options" => "",
                            ],
                            [
                                "name" => "人脸认证",
                                "key" => "member_config_auth_face_enable",
                                "type" => 4,
                                "required" => 0,
                                "value" => 1,
                                "desc" => "是否需要完成人脸认证",
                                "options" => "1:开启" . PHP_EOL . "2:关闭",
                            ],
                            [
                                "name" => "人脸失败次数",
                                "key" => "member_config_auth_face_fail_limit",
                                "type" => 2,
                                "required" => 1,
                                "value" => 3,
                                "desc" => "锁定周期内连续失败多少次后锁定",
                                "options" => "",
                            ],
                            [
                                "name" => "人脸锁定分钟",
                                "key" => "member_config_auth_face_lock_minutes",
                                "type" => 2,
                                "required" => 1,
                                "value" => 30,
                                "desc" => "失败次数过多后的锁定分钟数",
                                "options" => "",
                            ],
                            [
                                "name" => "人脸认证场景ID",
                                "key" => "member_config_auth_face_scene_id",
                                "type" => 1,
                                "required" => 1,
                                "value" => "",
                                "desc" => "阿里云金融级实人认证场景ID". PHP_EOL . "配置链接https://yundun.console.aliyun.com/?spm=5176.29188366.0.0.9a5a3e4dZtQBvm&p=cloudauth#/recordant",
                                "options" => "",
                            ],
                            [
                                "name" => "人脸认证Endpoint",
                                "key" => "member_config_auth_face_endpoint",
                                "type" => 1,
                                "required" => 1,
                                "value" => "cloudauth.cn-shanghai.aliyuncs.com",
                                "desc" => "阿里云金融级实人认证服务地址",
                                "options" => "",
                            ],
                            [
                                "name" => "人脸认证超时",
                                "key" => "member_config_auth_face_timeout",
                                "type" => 2,
                                "required" => 1,
                                "value" => 10,
                                "desc" => "请求超时时间，单位秒",
                                "options" => "",
                            ],
                        ],
                    ],

                ],
            ],
            [
                'name' => '附件配置',
                "key"  => "attachment_config",
                "children" => [
                    [
                        'name' => 'OSS配置',
                        "key"  => "attachment_config_oss",
                        "config" => array(
                            array(
                                "name"=> "Key",
                                "key"  => "attachment_config_oss_key",
                                "type"=> 1,
                                "required"=> 0,
                                "value"=> "",
                                "desc"=> "Access Key ID是您访问阿里云API的密钥，具有该账户完全的权限，请您妥善保管。",
                                "options"=> ""
                            ),array(
                                "name"=> "Secret",
                                "key"  => "attachment_config_oss_secret",
                                "type"=> 1,
                                "required"=> 0,
                                "value"=> "",
                                "desc"=> "Access Key Secret是您访问阿里云API的密钥，具有该账户完全的权限，请您妥善保管。(填写完Access Key ID 和 Access Key Secret 后请选择bucket)",
                                "options"=> ""
                            ),array(
                                "name"=> "Bucket",
                                "key"  => "attachment_config_oss_bucket",
                                "type"=> 1,
                                "required"=> 0,
                                "value"=> "",
                                "desc"=> "完善Access Key ID和Access Key Secret资料后可以选择存在的Bucket(请保证bucket为可公共读取的)，否则请手动输入。",
                                "options"=> ""
                            ),array(
                                "name"=> "地域",
                                "key"  => "attachment_config_oss_region",
                                "type"=> 1,
                                "required"=> 0,
                                "value"=> "",
                                "desc"=> "",
                                "options"=> ""
                            ),array(
                                "name"=> "自定义URL",
                                "key"  => "attachment_config_oss_endpoint",
                                "type"=> 1,
                                "required"=> 0,
                                "value"=> "",
                                "desc"=> "阿里云oss支持用户自定义访问域名，如果自定义了URL则用自定义的URL，如果未自定义，则用系统生成出来的URL。注：自定义url开头加http",
                                "options"=> ""
                            )
                        )
                    ],
                    [
                        'name' => '基础配置',
                        "key"  => "attachment_config_basic",
                        "config" => array(
                            array(
                                "name"=> "上传方式",
                                "key"  => "attachment_config_method",
                                "type"=> 4,
                                "required"=> 1,
                                "value"=> 1,
                                "options"=> "1:本地上传".PHP_EOL."2:阿里云OSS"
                            ),
                            array(
                                "name"=> "缩略设置",
                                "key"  => "attachment_config_thumb",
                                "type"=> 4,
                                "required"=> 1,
                                "value"=> 2,
                                "desc"=> "是否开启图片缩略图",
                                "options"=> "1:启用".PHP_EOL."2:禁用"
                            ),
                            array(
                                "name"=> "支持后缀",
                                "key"  => "attachment_config_ext",
                                "type"=> 1,
                                "required"=> 0,
                                "value"=> "bmp|png|jpeg|jpg|gif|mp3|wma|wav|amr|mp4|apk|pem|crt|cer|key|txt|pdf|docx",
                                "desc"=> "以 “|” 分割",
                                "options"=> ""
                            ),
                            array(
                                "name"=> "支持文件大小(MB)",
                                "key"  => "attachment_config_size",
                                "type"=> 1,
                                "required"=> 0,
                                "value"=> 10,
                                "desc"=> "默认单位为MB",
                                "options"=> ""
                            ),
                        )
                    ],


                ]
            ],
            [
                'name' => '协议配置',
                "key"  => "agreement_config",
                "children" => [
                    [
                        'name' => '关于我们',
                        "key"  => "agreement_config_about",
                        "config" => array(
                            array(
                                "name"=> "关于我们",
                                "key"  => "agreement_config_about",
                                "type"=> 9,
                                "required"=> 0,
                                "value"=> '',
                                "desc"=> "",
                                "options"=> ""
                            ),
                        )
                    ],
                    [
                        'name' => '用户协议',
                        "key"  => "agreement_config_user",
                        "config" => array(
                            array(
                                "name"=> "用户协议",
                                "key"  => "agreement_config_user",
                                "type"=> 9,
                                "required"=> 0,
                                "value"=> '',
                                "desc"=> "",
                                "options"=> ""
                            ),
                        )
                    ],
                    [
                        'name' => '隐私政策',
                        "key"  => "agreement_config_privacy",
                        "config" => array(
                            array(
                                "name"=> "隐私政策",
                                "key"  => "agreement_config_privacy",
                                "type"=> 9,
                                "required"=> 0,
                                "value"=> '',
                                "desc"=> "",
                                "options"=> ""
                            ),
                        )
                    ],
                ],
            ],
            [
                'name' => '财务配置',
                "key"  => "finance_config",
                "children" => [
                    [
                        'name' => '余额设置',
                        "key"  => "finance_config_money",
                        "config" => array(
                            array(
                                "name"=> "余额支付",
                                "key"  => "finance_config_money_enable",
                                "type"=> 4,
                                "required"=> 1,
                                "value"=> 1,
                                "desc"=> "",
                                "options"=> "1:是".PHP_EOL."2:否"
                            ),
                            array(
                                "name"=> "佣金转余额",
                                "key"  => "finance_config_money_to_commission_enable",
                                "type"=> 3,
                                "required"=> 0,
                                "value"=> '',
                                "desc"=> "",
                                "options"=> ""
                            ),
                            array(
                                "name"=> "温馨提示",
                                "key"  => "finance_config_money_tips",
                                "type"=> 3,
                                "required"=> 0,
                                "value"=> '',
                                "desc"=> "",
                                "options"=> ""
                            ),
                        )
                    ],
                    [
                        'name' => '提现设置',
                        "key"  => "finance_config_withdraw",
                        "config" => array(
                            array(
                                "name"=> "提现开关",
                                "key"  => "finance_config_withdraw_enable",
                                "type"=> 4,
                                "required"=> 0,
                                "value"=> 1,
                                "desc"=> "",
                                "options"=> "1:是".PHP_EOL."2:否"
                            ),
                            array(
                                "name"=> "提现方式",
                                "key"  => "finance_config_withdraw_type",
                                "type"=> 5,
                                "required"=> 1,
                                "value"=> '',
                                "desc"=> "",
                                "options"=> "1:支付宝".PHP_EOL."2:银行卡"
                            ),
                            array(
                                "name"=> "日提现次数",
                                "key"  => "finance_config_withdraw_limit_day",
                                "type"=> 2,
                                "required"=> 1,
                                "value"=> 1,
                                "desc"=> "一天最大提现次数",
                                "options"=> ""
                            ),
                            array(
                                "name"=> "提现最小金额",
                                "key"  => "finance_config_withdraw_min",
                                "type"=> 2,
                                "required"=> 1,
                                "value"=> 1,
                                "desc"=> "",
                                "options"=> ""
                            ),
                            array(
                                "name"=> "提现最高金额",
                                "key"  => "finance_config_withdraw_max",
                                "type"=> 2,
                                "required"=> 2,
                                "value"=> 100,
                                "desc"=> "",
                                "options"=> ""
                            ),
                            array(
                                "name"=> "提现手续费",
                                "key"  => "finance_config_withdraw_fee",
                                "type"=> 2,
                                "required"=> 1,
                                "value"=> 0,
                                "desc"=> "提现手续费(%)",
                                "options"=> ""
                            ),
                            array(
                                "name"=> "提现说明",
                                "key"  => "finance_config_withdraw_desc",
                                "type"=> 3,
                                "required"=> 0,
                                "value"=> '',
                                "desc"=> "",
                                "options"=> ""
                            ),
                        )
                    ],
                ]
            ],
            [
                'name' => '邮箱配置',
                'key'  => 'mail_config',
                'children' => [
                    [
                        'name' => 'SMTP设置',
                        'key'  => 'mail_config_smtp',
                        'config' => [
                            ['name' => '邮件驱动', 'key' => 'mail_config_smtp_driver', 'type' => 12, 'required' => 1, 'value' => 'smtp', 'desc' => '通常使用 SMTP', 'options' => 'smtp:SMTP'.PHP_EOL.'sendmail:Sendmail'.PHP_EOL.'log:日志（调试）'],
                            ['name' => 'SMTP服务器', 'key' => 'mail_config_smtp_host', 'type' => 1, 'required' => 1, 'value' => '', 'desc' => '例如 smtp.qq.com', 'options' => ''],
                            ['name' => 'SMTP端口', 'key' => 'mail_config_smtp_port', 'type' => 2, 'required' => 1, 'value' => 587, 'desc' => 'TLS 常用 587，SSL 常用 465', 'options' => ''],
                            ['name' => 'SMTP账号', 'key' => 'mail_config_smtp_username', 'type' => 1, 'required' => 1, 'value' => '', 'desc' => 'SMTP 登录账号，通常为完整邮箱地址', 'options' => ''],
                            ['name' => 'SMTP密码/授权码', 'key' => 'mail_config_smtp_password', 'type' => 10, 'required' => 1, 'value' => '', 'desc' => '建议填写邮箱服务商提供的客户端授权码', 'options' => ''],
                            ['name' => '发件邮箱', 'key' => 'mail_config_smtp_from_address', 'type' => 1, 'required' => 1, 'value' => '', 'desc' => '邮件中显示的发件邮箱地址', 'options' => ''],
                            ['name' => '发件人名称', 'key' => 'mail_config_smtp_from_name', 'type' => 1, 'required' => 1, 'value' => '', 'desc' => '邮件中显示的发件人名称', 'options' => ''],
                            ['name' => '加密协议', 'key' => 'mail_config_smtp_encryption', 'type' => 12, 'required' => 0, 'value' => 'tls', 'desc' => '根据邮箱服务商要求选择', 'options' => 'tls:TLS'.PHP_EOL.'ssl:SSL'.PHP_EOL.'none:不加密'],
                        ],
                    ],
                    [
                        'name' => '验证码设置',
                        'key'  => 'mail_config_basic',
                        'config' => [
                            ['name' => '验证码有效时间', 'key' => 'mail_config_basic_expire', 'type' => 2, 'required' => 1, 'value' => 5, 'desc' => '邮箱验证码有效时间，单位：分钟', 'options' => ''],
                            ['name' => '单邮箱每日上限', 'key' => 'mail_config_basic_max_day_num', 'type' => 2, 'required' => 1, 'value' => 10, 'desc' => '同一邮箱每天最多发送的验证码数量', 'options' => ''],
                            ['name' => '单IP每日上限', 'key' => 'mail_config_basic_max_ip_num', 'type' => 2, 'required' => 1, 'value' => 10, 'desc' => '同一 IP 每天最多发送的验证码数量', 'options' => ''],
                            ['name' => '最大验证尝试次数', 'key' => 'mail_config_basic_max_attempts', 'type' => 2, 'required' => 1, 'value' => 5, 'desc' => '验证码连续输入错误达到该次数后锁定', 'options' => ''],
                            ['name' => '验证锁定时间', 'key' => 'mail_config_basic_lock_minutes', 'type' => 2, 'required' => 1, 'value' => 30, 'desc' => '超过最大尝试次数后的锁定时间，单位：分钟', 'options' => ''],
                        ],
                    ],
                ],
            ],
            [
                'name' => '客服配置',
                "key"  => "kefu_config",
                "children" => [
                    [
                        'name' => 'SSL设置',
                        "key"  => "kefu_config_ssl",
                        "config" => array(
                            array(
                                "name"=> "是否校验证书",
                                "key"  => "kefu_config_ssl_enable",
                                "type"=> 4,
                                "required"=> 1,
                                "value"=> '',
                                "desc"=> "",
                                "options"=> "1开启".PHP_EOL."2:关闭"
                            ),
                        )
                    ],
                    [
                        'name' => '基本设置',
                        "key"  => "kefu_config_basic",
                        "config" => array(
                            array(
                                "name"=> "客服类型",
                                "key"  => "kefu_config_basic_type",
                                "type"=> 4,
                                "required"=> 1,
                                "value"=> 1,
                                "desc"=> "",
                                "options"=> "-1:关闭".PHP_EOL."1:系统客服".PHP_EOL."2:拨打电话".PHP_EOL."3:跳转链接"
                            ),
                            array(
                                "name"=> "客服电话",
                                "key"  => "kefu_config_basic_mobile",
                                "type"=> 1,
                                "required"=> 1,
                                "value"=> "",
                                "desc"=> "",
                            ),
                            array(
                                "name"=> "跳转链接",
                                "key"  => "kefu_config_basic_href",
                                "type"=> 1,
                                "required"=> 1,
                                "value"=> "",
                                "desc"=> "",
                            ),
                        )
                    ],
                ],
            ]
        ];

        $this->createCategories($categorys);
        dump('配置添加 success');

//        $categorys = $this->recursion($categorys);
//        foreach ($categorys as $item) {
//            $model = (new \App\Models\Setting\SysConfigCategory)->vkCreate($item);
//            $category_id = $model->id;
//            if (isset($item["config"])){
//                foreach ($item["config"] as $key => $value) {
//                    $value["category_id"] = $category_id;
//                    $model = (new \App\Models\Setting\SysConfig)->vkCreate($value);
//                }
//            }
//        }
    }

    protected function createCategories(array $categories, int $parentId = 0): void
    {
        foreach ($categories as $category) {
            $children = $category['children'] ?? [];
            $configs  = $category['config'] ?? [];

            unset($category['children'], $category['config']);
            $category['parent_id'] = $parentId;
            $category['is_system'] = 1;

            $categoryModel = (new SysConfigCategory)->vkCreate($category);

            // 插入配置项
            foreach ($configs as $config) {
                $config['category_id'] = $categoryModel->id;
                $config['is_system'] = 1;
                (new SysConfig)->vkCreate($config);
            }

            // 递归处理子分类
            if (!empty($children)) {
                $this->createCategories($children, $categoryModel->id);
            }
        }
    }

    protected function recursion($categorys, $pid = 0)
    {
        global $res;
        foreach ($categorys as &$m) {
            global $id;
            if (!$m['id']) {
                $m['id'] = ++$id;
            }
            if ($pid) {
                $m['parent_id'] = $pid;
            }
            if (is_array($m['children'])) {
                $m['children'] = $this->recursion($m['children'], $id);
                unset($m['children']);
            }
            $res[] = $m;
        }
        return $res;
    }
}
