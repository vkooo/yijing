<?php
/*
 * // +----------------------------------------------------------------------
 * // | SgAdmin快速开发前后端分离管理后台（PHP版）
 * // +----------------------------------------------------------------------
 * // | 欢迎阅读学习系统程序代码，建议反馈是我们前进的动力
 * // | 未经许可不能去掉SgAdmin相关版权
 * // | github：https://github.com/vkooo
 * // | 访问官网：https://www.vk7.cc
 * // | SgAdmin团队 版权所有 拥有最终解释权
 * // +----------------------------------------------------------------------
 * // | Author: SgAdmin Team <author: 1013143203@qq.com>
 * // +----------------------------------------------------------------------
 */

namespace App\Plugin\Sms;

use App\Exceptions\SmsException;

/**
 * 短信驱动抽象基类。
 *
 * 新增短信厂商时必须继承该类，并实现默认凭据和发送方法。
 */
abstract class AbstractSms
{
    /** @var string|null */
    protected $secretID;

    /** @var string|null */
    protected $secretKey;

    public function __construct($secretID = null, $secretKey = null)
    {
        $credentials = $this->getDefaultCredentials();
        $this->secretID = $secretID !== null ? $secretID : ($credentials['secretID'] ?? null);
        $this->secretKey = $secretKey !== null ? $secretKey : ($credentials['secretKey'] ?? null);

        $this->initialize();
    }

    /**
     * 获取当前短信厂商的默认凭据。
     *
     * @return array{secretID:mixed,secretKey:mixed}
     */
    abstract protected function getDefaultCredentials(): array;

    /**
     * 发送短信。
     *
     * @throws SmsException
     */
    abstract public function sendSms($params): string;

    /**
     * 凭据就绪后的驱动初始化钩子。
     */
    protected function initialize(): void
    {
    }

    /**
     * 将后台配置的模板列表转换为按业务标识索引的模板映射。
     */
    protected function getTemplateMap(array $templates): array
    {
        $map = [];
        foreach ($templates as $item) {
            if (empty($item['key'])) {
                continue;
            }

            $code = $item['value'] ?? $item['code'] ?? $item['template_code'] ?? $item['template_id'] ?? '';
            if (!$code) {
                continue;
            }

            $map[$item['key']] = [
                'code' => $code,
                'variables' => $this->parseVariables($item['variables'] ?? $item['params'] ?? []),
            ];
        }

        return $map;
    }

    protected function getTemplate(array $templates, $templateKey): array
    {
        $templateMap = $this->getTemplateMap($templates);
        if (!isset($templateMap[$templateKey])) {
            throw new SmsException('暂无短信模版');
        }

        return $templateMap[$templateKey];
    }

    protected function parseVariables($variables): array
    {
        if (is_array($variables)) {
            return array_values(array_filter(array_map('trim', $variables), 'strlen'));
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/[,，\s]+/', (string) $variables)),
            'strlen'
        ));
    }

    /**
     * 校验命名模板变量，例如 code、minute。
     *
     * @throws SmsException
     */
    protected function validateTemplateParam(array $templateConfig, array $param): void
    {
        if (empty($templateConfig['variables'])) {
            return;
        }

        $missing = array_values(array_filter($templateConfig['variables'], function ($key) use ($param) {
            return !array_key_exists($key, $param);
        }));
        if ($missing) {
            throw new SmsException('短信模板参数缺失：' . implode('、', $missing));
        }

        $extra = array_values(array_diff(array_keys($param), $templateConfig['variables']));
        if ($extra) {
            throw new SmsException('短信模板参数多余：' . implode('、', $extra));
        }
    }

    /**
     * 按模板变量顺序生成厂商需要的位置参数数组。
     *
     * @throws SmsException
     */
    protected function getTemplateParamSet(array $templateConfig, array $param): array
    {
        if (empty($templateConfig['variables'])) {
            return array_values($param);
        }

        if ($this->isPositionVariables($templateConfig['variables'])) {
            $values = array_values($param);
            $needCount = count($templateConfig['variables']);
            if (count($values) !== $needCount) {
                throw new SmsException("短信模板参数数量不匹配：需要 {$needCount} 个，实际 " . count($values) . ' 个');
            }

            return $values;
        }

        $this->validateTemplateParam($templateConfig, $param);

        return array_map(function ($key) use ($param) {
            return $param[$key];
        }, $templateConfig['variables']);
    }

    protected function isPositionVariables(array $variables): bool
    {
        return !empty($variables) && count(array_filter($variables, function ($item) {
            return preg_match('/^\d+$/', (string) $item);
        })) === count($variables);
    }

    protected function normalizeMobiles($mobile): array
    {
        return array_map('strval', is_array($mobile) ? $mobile : [$mobile]);
    }
}
