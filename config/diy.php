<?php
return array(
    'name' => '页面装修',
    'desc' => '页面装修',
    'tabbar' =>
        array(
            'data' =>
                array(
                    'sync' => 1,
                    'font_color' => '#000000',
                    'font_selected_color' => '#333333',
                    'bg_color' => '#FFFFFF',
                    'total' => 2,
                ),
            'btns' =>
                array(
                    0 =>
                        array(
                            'pagePath' => '/pages/index/index',
                            'text' => '导航名称',
                            'selected_text' => '导航名称',
                            'icon_path' => NULL,
                            'icon_selected_path' => NULL,
                            'font_size' => 12,
                            'font_selected_size' => 12,
                            'icon_size' => 24,
                            'icon_selected_size' => 24,
                        ),
                    1 =>
                        array(
                            'pagePath' => '/member/index',
                            'text' => '导航名称',
                            'selected_text' => NULL,
                            'icon_path' => 'http://vk666.oss-cn-beijing.aliyuncs.com/upload/2024/12/13/1734019583576_47c4e251d-jpg-942w-942h-progressive.png',
                            'icon_selected_path' => 'http://vk666.oss-cn-beijing.aliyuncs.com/upload/2024/12/13/1734019693446_wechatimg27858(1).png',
                            'font_size' => 12,
                            'font_selected_size' => NULL,
                            'icon_size' => 24,
                            'icon_selected_size' => '40',
                        ),
                ),
        ),
    "modules"=> array(
        "basic"=> array(
            "title"=> "基础组件",
            "list"=> array(
                "text"=> array(
                    "title"=> "标题",
                    "icon"=> "iconfont iconbiaotipc",
                    "status"=> 1,
                    "text"=> "标题",
                    "align"=> "center",
                    "fontSize"=> 16,
                    "fontWeight"=> "normal",
                    "textColor"=> "#333333",
                    "bgColor"=> "#ffffff",
                    "bgImg"=> "",
                    "url"=> ""
                ),
                "notice-bar"=> array(
                    "icon"=> "",
                    "title"=> "通知",
                    "textList"=> [
                        ["text"=> "通知内容"]
                    ],
                    "fontSize"=> 16,
                    "fontWeight"=> "normal",
                    "textColor"=> "#f9ae3d",
                    "direction"=> "row",
                    "step"=> "2",
                    "bgColor"=> "#fdf6ec",
                    "speed"=> 80,
                    "url"=> ""
                ),
                "search"=> array(
                    "icon"=> "",
                    "title"=> "搜索框",
                    "shape"=> "round",
                    "bgColor"=> "#f2f2f2",
                    "textColor"=> "#606266",
                    "placeholderColor"=> "#909399",
                    "placeholder"=> "请输入关键字",
                    "clearabled"=> true,
                    "showAction"=> true,
                    "actionText"=> "搜索",
                    "align"=> "left",
                    "disabled"=> false,
                    "height"=> 32,
                    "searchIcon"=> "search",
                    "searchIconSize"=> 22,
                    "searchIconColor"=> "#909399",
                ),
                "nav-btn"=> array(
                    "icon"=> "",
                    "title"=> "图文导航",
                    "bgColor"=> "",
                    "layout"=> "horizontal", // vertical
                    "mode"=> 1, // 图文导航 图片导航 文字导航
                    "display_mode"=> "single", // single multiple 显示方式
                    "show_style"=> 1, // 展示风格
                    "row_num"=> 3, // 每行数量
                ),
                "cell"=> array(
                    "icon"=> "",
                    "title"=> "列表按钮",
                    "content"=> "",
                    "bgColor"=> "",
                ),
                "single-img"=> array(
                    "icon"=> "",
                    "title"=> "单图",
                    "src"=> "",
                    "height"=> 375,
                    "bgColor"=> "transparent",
                    "radius"=> 0,
                ),
                "multiple-img"=> array(
                    "icon"=> "",
                    "title"=> "多图",
                    "list"=> array(),
                    "layout"=> 2,
                    "bgColor"=> "",
                ),
                "gap"=> array(
                    "icon"=> "",
                    "title"=> "辅助空白",
                    "height"=> 20,
                    "bgColor"=> "#ffffff",
                ),
                "divider"=> array(
                    "icon"=> "",
                    "title"=> "分割线",
                    "type"=> "hairline",
                    "textPosition"=> "center",
                    "textSize"=> 14,
                    "textColor"=> "#909399",
                    "lineColor"=> "#dcdfe6",
                ),
                "cube-img"=> array(
                    "icon"=> "",
                    "title"=> "图片魔方",
                    "list"=> array(),
                    "bgColor"=> "",
                ),
                "rich-text"=> array(
                    "icon"=> "",
                    "title"=> "富文本",
                    "content"=> "",
                    "bgColor"=> "",
                ),


                "float"=> array(
                    "icon"=> "",
                    "title"=> "悬浮按钮",
                    "shape"=> "round",
                    "iconSize"=> 40,
                    "url"=> "",
                    "bottomPx"=> 30,
                    "sidePx"=> 10,
                    "size"=> 50,
                    "disabled"=> false,
                    "canDocking"=> true,
                    "bgColor"=> "",
                ),
            ),
        )
    )
);
