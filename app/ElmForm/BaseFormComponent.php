<?php

namespace App\ElmForm;

use FormBuilder\Driver\FormComponent;

/**
 * 项目自定义表单组件基类。
 *
 * 统一处理组件值、Props 合并和必填校验，避免各组件重复实现。
 */
abstract class BaseFormComponent extends FormComponent
{
    protected $requiredValidationAdded = false;

    protected function init()
    {
        $this->onValueChanged($this->getValue());
    }

    /** @return static */
    public function setProps(array $props)
    {
        if (array_key_exists('value', $props)) {
            $this->setValue($props['value']);
            unset($props['value']);
        }

        $this->props = array_merge($this->props ?? [], $props);
        return $this;
    }

    /** @return static */
    public function setRequired($message = null)
    {
        return $this->setValidate($message, true);
    }

    /** @return static */
    public function setValue($value = null)
    {
        if (is_null($value)) {
            $value = $this->defaultValue;
        }

        $this->value = $value;
        $this->onValueChanged($value);
        return $this;
    }

    protected function onValueChanged($value)
    {
    }

    /** @return static */
    public function setValidate($message = null, $required = true)
    {
        $this->props['required'] = (bool)$required;
        if (!$required || $this->requiredValidationAdded) {
            return $this;
        }

        $this->appendValidate(
            $this->createValidate()
                ->message($message ?: $this->getPlaceHolder())
                ->required()
        );
        $this->requiredValidationAdded = true;

        return $this;
    }

    /** @return static */
    public function required($message = null)
    {
        return $this->setRequired($message);
    }
}
