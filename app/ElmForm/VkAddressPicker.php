<?php

namespace App\ElmForm;

use App\Utils\MapUtil;
use FormBuilder\Factory\Elm;

/**
 * 地图选址组件。
 *
 * 值格式：address、latitude、longitude。
 */
class VkAddressPicker extends BaseFormComponent
{
    protected $defaultValue = null;

    protected $defaultProps = [
        'mapProvider' => 'tencent',
        'mapKey' => '',
        'mapReferer' => 'vk_referer',
        'mapSecurityCode' => '',
        'placeholder' => '请在地图中选择门店地址',
        'pickerTitle' => '选择门店地址',
        'privacyTip' => '搜索或移动地图后，请点击地图下方的具体地址条目；选中后会自动返回门店表单。门店地址和坐标只用于后台距离计算，不会下发给公开页面。',
        'required' => false,
    ];

    protected function init()
    {
        parent::init();
        $this->props = array_merge($this->props ?? [], MapUtil::pickerProps());
    }

    public function createValidate()
    {
        return Elm::validateObject();
    }
}
